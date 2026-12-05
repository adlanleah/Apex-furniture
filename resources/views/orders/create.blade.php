<x-layout title="New Order">
    <div class="page-head"><div><h1>New client order</h1><p>Materials and workshop capacity are checked live as you build the order.</p></div></div>

    <form method="POST" action="{{ route('orders.store') }}" id="order-form">
        @csrf
        <div class="grid g2">
            <div class="card">
                <h3>1 · Client &amp; schedule</h3>
                <div class="field suggest">
                    <label>Client <small class="muted">(start typing — instant search)</small></label>
                    <input type="text" id="client-search" autocomplete="off" placeholder="Search company, contact or phone…" required>
                    <input type="hidden" name="client_id" id="client-id" value="{{ old('client_id') }}">
                    <div class="suggest-list" id="client-results" hidden></div>
                    <div id="client-picked" class="ok-text" style="margin-top:6px"></div>
                </div>
                <div class="form-grid">
                    <div class="field"><label>Order date</label><input type="date" name="order_date" value="{{ old('order_date', today()->toDateString()) }}" required></div>
                    <div class="field"><label>Start date</label><input type="date" name="start_date" value="{{ old('start_date') }}"></div>
                    <div class="field"><label>Delivery due date</label><input type="date" name="due_date" value="{{ old('due_date') }}" required></div>
                    <div class="field"><label>Designer</label>
                        <select name="designer_id"><option value="">— Unassigned —</option>
                            @foreach($designers as $d)<option value="{{ $d->id }}" @selected(old('designer_id') == $d->id)>{{ $d->name }}</option>@endforeach
                        </select></div>
                </div>
                <div class="field"><label>Craftsman <small class="muted">(only craftsmen with free capacity can be chosen)</small></label>
                    <select name="craftsman_id" id="craftsman-select">
                        <option value="">— Unassigned —</option>
                        @foreach($workload as $w)
                            <option value="{{ $w['id'] }}" @disabled($w['full']) @selected(old('craftsman_id') == $w['id'])>{{ $w['name'] }} — {{ $w['active'] }}/{{ $w['max'] }} active {{ $w['full'] ? '(FULL)' : '' }}</option>
                        @endforeach
                    </select></div>
                <div class="field"><label>Client specifications</label><textarea name="specifications" rows="3" placeholder="Dimensions, finish, branding, delivery notes…">{{ old('specifications') }}</textarea></div>
            </div>

            <div class="card">
                <h3><x-icon name="worker" /> Live craftsman workload <small class="muted" id="wl-time"></small></h3>
                <div id="workload">
                    @foreach($workload as $w)
                        <div style="margin-bottom:14px">
                            <div style="display:flex;justify-content:space-between"><strong>{{ $w['name'] }}</strong><span class="muted">{{ $w['active'] }} / {{ $w['max'] }}</span></div>
                            <div class="bar {{ $w['full'] ? 'full' : ($w['percent'] >= 70 ? 'warn' : '') }}"><span style="width:{{ $w['percent'] }}%"></span></div>
                        </div>
                    @endforeach
                </div>
                <h3 style="margin-top:22px"><x-icon name="materials" /> Material availability</h3>
                <div id="material-box" class="muted">Add products to check stock…</div>
                <label style="font-weight:500;margin-top:12px;display:none" id="override-wrap">
                    <input type="checkbox" name="override_material" value="1"> Accept material shortage (stock will be replenished)
                </label>
            </div>
        </div>

        <div class="card">
            <h3>2 · Items <button type="button" class="btn btn-sm btn-teal" id="add-item"><x-icon name="plus" /> Add item</button></h3>
            <div class="table-wrap"><table>
                <thead><tr><th style="width:32%">Product</th><th style="width:10%">Qty</th><th style="width:18%">Unit price (UGX)</th><th>Custom notes</th><th class="right">Line total</th><th></th></tr></thead>
                <tbody id="items"></tbody>
                <tfoot><tr><td colspan="4" class="right"><strong>Order total</strong></td><td class="right"><strong id="grand">UGX 0</strong></td><td></td></tr></tfoot>
            </table></div>
        </div>
        <button class="btn btn-amber">Create order</button>
        <a class="btn btn-ghost" href="{{ route('orders.index') }}">Cancel</a>
    </form>

    <script>
        const products = {!! json_encode($products->map(fn ($p) => ['id' => $p->id, 'name' => $p->name . ' (' . $p->sku . ')', 'price' => (float) $p->base_price])->values()) !!};
        const csrf = document.querySelector('meta[name=csrf-token]').content;
        const fmt = n => 'UGX ' + Math.round(n).toLocaleString();
        const body = document.getElementById('items');
        let idx = 0, timer;

        function addRow(pid = '', qty = 1) {
            const i = idx++;
            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td><select name="items[${i}][product_id]" required><option value="">Choose…</option>${products.map(p => `<option value="${p.id}" data-price="${p.price}" ${p.id == pid ? 'selected' : ''}>${p.name}</option>`).join('')}</select></td>
                <td><input type="number" min="1" name="items[${i}][quantity]" value="${qty}" required></td>
                <td><input type="number" min="0" step="1000" name="items[${i}][unit_price]" required></td>
                <td><input name="items[${i}][description]" placeholder="e.g. walnut finish"></td>
                <td class="right line">UGX 0</td>
                <td><button type="button" class="btn btn-sm btn-coral rm">✕</button></td>`;
            body.appendChild(tr);
            const sel = tr.querySelector('select'), price = tr.querySelector('[name$="[unit_price]"]');
            sel.addEventListener('change', () => { price.value = sel.selectedOptions[0].dataset.price || ''; refresh(); });
            tr.addEventListener('input', refresh);
            tr.querySelector('.rm').onclick = () => { tr.remove(); refresh(); };
        }

        function refresh() {
            let total = 0;
            body.querySelectorAll('tr').forEach(tr => {
                const q = +tr.querySelector('[name$="[quantity]"]').value || 0, p = +tr.querySelector('[name$="[unit_price]"]').value || 0;
                tr.querySelector('.line').textContent = fmt(q * p); total += q * p;
            });
            document.getElementById('grand').textContent = fmt(total);
            clearTimeout(timer); timer = setTimeout(checkMaterials, 350);   // debounce AJAX call
        }

        // AJAX #1: live material availability
        async function checkMaterials() {
            const items = [...body.querySelectorAll('tr')].map(tr => ({
                product_id: tr.querySelector('select').value, quantity: tr.querySelector('[name$="[quantity]"]').value
            })).filter(i => i.product_id);
            const box = document.getElementById('material-box'), wrap = document.getElementById('override-wrap');
            if (!items.length) { box.textContent = 'Add products to check stock…'; wrap.style.display = 'none'; return; }
            const res = await fetch('{{ route('ajax.materials') }}', {
                method: 'POST', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf}, body: JSON.stringify({items})
            });
            if (!res.ok) return;
            const data = await res.json();
            box.innerHTML = data.rows.length ? data.rows.map(r => `<div style="display:flex;justify-content:space-between;padding:5px 0;border-bottom:1px solid #f6ede0">
                <span>${r.name}</span><span class="${r.ok ? 'ok-text' : 'bad-text'}">${r.ok ? '✔' : '✖'} need ${r.required} / have ${r.available} ${r.unit}</span></div>`).join('')
                : 'These products have no bill of materials.';
            wrap.style.display = data.ok ? 'none' : 'block';
        }

        // AJAX #2: instant client search
        const cs = document.getElementById('client-search'), cr = document.getElementById('client-results');
        let ct;
        cs.addEventListener('input', () => {
            document.getElementById('client-id').value = ''; document.getElementById('client-picked').textContent = '';
            clearTimeout(ct);
            ct = setTimeout(async () => {
                const res = await fetch('{{ route('ajax.clients') }}?q=' + encodeURIComponent(cs.value), {headers: {'Accept': 'application/json'}});
                const list = await res.json();
                cr.innerHTML = list.map(c => `<div data-id="${c.id}" data-name="${c.company_name}"><strong>${c.company_name}</strong><div class="muted">${c.contact_person} · ${c.phone ?? ''}</div></div>`).join('') || '<div class="muted">No clients found</div>';
                cr.hidden = false;
            }, 200);
        });
        cs.addEventListener('focus', () => cs.dispatchEvent(new Event('input')));
        cr.addEventListener('click', e => {
            const d = e.target.closest('[data-id]'); if (!d) return;
            document.getElementById('client-id').value = d.dataset.id; cs.value = d.dataset.name;
            document.getElementById('client-picked').textContent = '✔ Client selected'; cr.hidden = true;
        });
        document.addEventListener('click', e => { if (!e.target.closest('.suggest')) cr.hidden = true; });
        document.getElementById('order-form').addEventListener('submit', e => {
            if (!document.getElementById('client-id').value) { e.preventDefault(); alert('Please pick a client from the search results.'); }
        });

        // AJAX #3: refresh workload every 15 s
        setInterval(async () => {
            const res = await fetch('{{ route('ajax.workload') }}', {headers: {'Accept': 'application/json'}});
            if (!res.ok) return;
            const rows = await res.json();
            document.getElementById('workload').innerHTML = rows.map(w => `<div style="margin-bottom:14px">
                <div style="display:flex;justify-content:space-between"><strong>${w.name}</strong><span class="muted">${w.active} / ${w.max}</span></div>
                <div class="bar ${w.full ? 'full' : (w.percent >= 70 ? 'warn' : '')}"><span style="width:${w.percent}%"></span></div></div>`).join('');
            document.getElementById('wl-time').textContent = 'updated ' + new Date().toLocaleTimeString();
        }, 15000);

        document.getElementById('add-item').onclick = () => addRow();
        addRow();
    </script>
</x-layout>
