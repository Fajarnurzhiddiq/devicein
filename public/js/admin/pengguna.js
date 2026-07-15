function bukaModalEditPengguna(elemen) {
    // 1. Ambil data dari tombol yang diklik
    const id = elemen.getAttribute("data-id");
    const name = elemen.getAttribute("data-name");
    const email = elemen.getAttribute("data-email");
    const phone = elemen.getAttribute("data-phone");
    const role = elemen.getAttribute("data-role");
    const status = elemen.getAttribute("data-status");

    // 2. Isi form di dalam modal
    document.getElementById("edit_user_name").value = name;
    document.getElementById("edit_user_email").value = email;
    document.getElementById("edit_user_phone").value =
        phone === "null" || phone === "" ? "" : phone;

    // Set Dropdown Role dan Status
    document.getElementById("edit_user_role").value = role;
    document.getElementById("edit_user_status").value = status
        ? status
        : "Aktif";

    // 3. Ubah action URL pada form agar mengarah ke ID pengguna yang tepat
    const formEdit = document.getElementById("formEditPengguna");
    formEdit.action = `/admin/pengguna/${id}`;

    // 4. Tampilkan modal
    document.getElementById("modalEditPengguna").classList.add("show");
}

function tutupModalPengguna() {
    document.getElementById("modalEditPengguna").classList.remove("show");
}
