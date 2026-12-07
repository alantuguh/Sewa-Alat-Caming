import './bootstrap';

import Alpine from 'alpinejs';
import './charts';

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || '';

function userDefaults() {
    const el = document.getElementById('reservation-defaults');
    try {
        return JSON.parse(el?.textContent || '{}');
    } catch (_) {
        return {};
    }
}

function initialReservation() {
    const el = document.getElementById('reservation-initial');
    try {
        const data = JSON.parse(el?.textContent || '{}');
        return {
            initialItems: Array.isArray(data.items) ? data.items : [],
            initialPackageId: data.package_id ?? null,
        };
    } catch (_) {
        return { initialItems: [], initialPackageId: null };
    }
}

window.Alpine = Alpine;

Alpine.data('reservationForm', ({ checkUrl, submitUrl }) => {
    const { initialItems, initialPackageId } = initialReservation();
    return {
        mode: initialPackageId ? 'package' : 'items',
        items: Array.isArray(initialItems) ? initialItems : [],
        packageId: initialPackageId,
        showPicker: !(initialItems?.length || initialPackageId),
        startDate: '',
        endDate: '',
        quote: null,
        checking: false,
        busy: false,
        flashError: '',
        form: userDefaults(),

        init() {
            this.startDate = new Date().toISOString().slice(0, 10);
            const d = new Date();
            d.setDate(d.getDate() + 2);
            this.endDate = d.toISOString().slice(0, 10);
        },

        removeItem(id) {
            this.items = this.items.filter((item) => item.equipment_id !== id);
            this.quote = null;
        },

        clearSelection() {
            this.items = [];
            this.packageId = null;
            this.quote = null;
            this.showPicker = true;
        },

        rupiah(n) {
            return 'Rp' + Number(n).toLocaleString('id-ID');
        },

        toggleItem(id) {
            this.items = this.items.some((item) => item.equipment_id === id)
                ? this.items.filter((item) => item.equipment_id !== id)
                : [...this.items, { equipment_id: id, qty: 1 }];
            this.quote = null;
        },

        isSelected(id) {
            return this.items.some((item) => item.equipment_id === id);
        },

        qtyOf(id) {
            return this.items.find((item) => item.equipment_id === id)?.qty ?? 1;
        },

        incQty(id, max) {
            if (!this.isSelected(id)) {
                this.items = [...this.items, { equipment_id: id, qty: 1 }];
                this.quote = null;
                return;
            }
            this.setQty(id, Math.min(max, this.qtyOf(id) + 1));
        },

        decQty(id) {
            if (!this.isSelected(id)) return;
            this.setQty(id, this.qtyOf(id) - 1);
        },

        setQty(id, qty) {
            this.items = this.items.map((item) => (item.equipment_id === id ? { ...item, qty: Math.max(1, qty) } : item));
            this.quote = null;
        },

        clearQuote() {
            this.quote = null;
        },

        showError(message) {
            this.flashError = message;
            setTimeout(() => (this.flashError = ''), 10000);
        },

        money() {
            const payload = {
                mode: this.mode,
                package_id: this.packageId,
                items: this.items,
                start_date: this.startDate,
                end_date: this.endDate,
            };
            return this.mode === 'package' ? { ...payload, package_id: this.packageId } : payload;
        },

        async check() {
            this.checking = true;
            try {
                const res = await fetch(checkUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf(), Accept: 'application/json' },
                    body: JSON.stringify({
                        mode: this.mode,
                        package_id: this.packageId,
                        items: this.items,
                        start_date: this.startDate,
                        end_date: this.endDate,
                    }),
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    throw new Error(data.error || data.message || 'Gagal mengecek stok.');
                }
                this.quote = data;
            } catch (e) {
                this.showError(e.message);
                this.quote = null;
            } finally {
                this.checking = false;
            }
        },

        async submit() {
            this.busy = true;
            try {
                if (!this.quote) {
                    await this.check();
                    if (!this.quote) return;
                }

                const res = await fetch(submitUrl, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf(), Accept: 'application/json' },
                    body: JSON.stringify({
                        mode: this.mode,
                        package_id: this.packageId,
                        items: this.items,
                        start_date: this.startDate,
                        end_date: this.endDate,
                        contact_name: this.form.contact_name,
                        contact_email: this.form.contact_email,
                        contact_phone: this.form.contact_phone,
                    }),
                });

                if (res.ok) {
                    const data = await res.json();
                    window.location = data.redirect;
                    return;
                }

                const payload = await res.json();
                const message = payload.errors ? Object.values(payload.errors).flat().join(' ') : (payload.message || payload.error);
                this.showError(message || 'Gagal membuat reservasi.');
            } catch (e) {
                this.showError(e.message || 'Terjadi kesalahan jaringan.');
            } finally {
                this.busy = false;
            }
        },
    };
});

// Parallax siluet gunung — matikan bila pengguna meminta reduced motion
(function initParallax() {
    const layers = [...document.querySelectorAll('[data-parallax]')];
    if (!layers.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    let ticking = false;
    const update = () => {
        const y = window.scrollY;
        layers.forEach((el) => {
            const depth = parseFloat(el.dataset.parallax) || 0.05;
            el.style.transform = `translate3d(0, ${(y * depth * -1).toFixed(1)}px, 0)`;
        });
        ticking = false;
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(update);
        }
    }, { passive: true });

    update();
})();

Alpine.start();
