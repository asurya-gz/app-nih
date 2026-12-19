const one = selector => document.querySelector(selector);
const toggle = one('#open-menu');
const sidebar = one('#sidebar');
function menu(open) {
    sidebar.classList.toggle('opened', open);
    toggle.setAttribute('aria-expanded', String(open));
    one('.veil').hidden = !open;
    (open ? one('#close-menu') : toggle).focus();
}
toggle?.addEventListener('click', () => menu(true));
one('#close-menu')?.addEventListener('click', () => menu(false));
one('.veil')?.addEventListener('click', () => menu(false));
document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && sidebar?.classList.contains('opened')) menu(false);
});
one('#reveal')?.addEventListener('click', function () {
    const input = one('#password');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    this.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    this.firstElementChild.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
});
const zone = one('.drop-zone');
if (zone) {
    const input = zone.querySelector('input');
    function validate() {
        const files = input.files;
        const file = files[0];
        const invalid = files.length > 1 || (file && (!/\.pdf$/i.test(file.name) || file.size > 10485760));
        input.setCustomValidity(invalid ? 'Pilih satu PDF maksimal 10 MB.' : '');
        one('#file-name').textContent = invalid ? input.validationMessage : file?.name || 'Tarik PDF ke sini atau pilih berkas';
        zone.classList.toggle('invalid', Boolean(invalid));
        if (invalid) input.reportValidity();
    }
    input.addEventListener('change', validate);
    zone.addEventListener('dragover', e => {
        e.preventDefault();
        zone.classList.add('over');
    });
    zone.addEventListener('dragleave', () => zone.classList.remove('over'));
    zone.addEventListener('drop', e => {
        e.preventDefault();
        zone.classList.remove('over');
        input.files = e.dataTransfer.files;
        validate();
    });
}
const dialog = one('#confirm-action');
document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', e => {
        if (form.dataset.approved) return;
        e.preventDefault();
        one('#question').textContent = form.dataset.confirm;
        dialog.returnValue = '';
        dialog.addEventListener('close', () => {
            if (dialog.returnValue === 'yes') {
                form.dataset.approved = 'true';
                form.requestSubmit();
                delete form.dataset.approved;
            }
        }, {once:true});
        dialog.showModal();
    });
});
document.querySelectorAll('.alert-success').forEach(alert => {
    const close = document.createElement('button');
    close.className = 'btn-close float-end';
    close.type = 'button';
    close.setAttribute('aria-label','Tutup notifikasi');
    close.onclick = () => alert.remove();
    alert.append(close);
});
