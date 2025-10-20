import Swal from "sweetalert2";

export function ConfirmDialog(title, onDeleteConfirm, yesLabel = "Ya, Hapus!", noLabel = "Tidak, Batalkan!"){
    const swalWithBootstrapButtons = Swal.mixin({
        customClass: {
            confirmButton: "bg-green-600 text-white px-4 py-2 rounded-xl font-semibold",
            cancelButton: "bg-red-600 text-white px-4 py-2 rounded-xl font-semibold",
            actions: "flex items-center gap-2",
        },
        buttonsStyling: true
    });

    swalWithBootstrapButtons.fire({
        title: "Perhatian!",
        text: title,
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: yesLabel,
        cancelButtonText: noLabel,
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            onDeleteConfirm()
        }
    });
}
