function confirmDelete(url, tableNumber) {
    Swal.fire({
        title: "Konfirmasi Hapus",
        text: `Apakah Anda yakin ingin menghapus Meja ${tableNumber}? Tindakan ini tidak dapat diundoing.`,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Ya, Hapus",
        cancelButtonText: "Batal",
        confirmButtonColor: "#dc2626",
        cancelButtonColor: "#6b7280",
        buttonsStyling: true,
        customClass: {
            confirmButton: "px-5 py-2 rounded-lg font-medium text-white",
            cancelButton: "px-5 py-2 rounded-lg font-medium text-white",
        },
    }).then((result) => {
        if (result.isConfirmed) {
            // Buat form dinamis untuk kirim DELETE request
            const form = document.createElement("form");
            form.method = "POST";
            form.action = url;

            // CSRF Token
            const csrfInput = document.createElement("input");
            csrfInput.type = "hidden";
            csrfInput.name = "_token";
            csrfInput.value = document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content");
            form.appendChild(csrfInput);

            // Spoofing method DELETE
            const methodInput = document.createElement("input");
            methodInput.type = "hidden";
            methodInput.name = "_method";
            methodInput.value = "DELETE";
            form.appendChild(methodInput);

            document.body.appendChild(form);
            form.submit();
        }
    });
}
