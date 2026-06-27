document.addEventListener("DOMContentLoaded", function () {
    const archiveForm = document.getElementById("archiveForm");
    const saveStatus = document.getElementById("save-status");

    if (!archiveForm) return;

    function doAutosave() {
        if (saveStatus) {
            saveStatus.innerText = "Sedang menyimpan draf...";
            saveStatus.style.background = "#f59e0b";
        }

        const formData = new FormData(archiveForm);
        // Hapus file biner dari data draf agar tidak membocorkan file kosong ke autosave
        formData.delete("docFile"); 

        fetch("autosave.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success" && saveStatus) {
                saveStatus.innerText = "Semua perubahan draf disimpan (" + data.time + ")";
                saveStatus.style.background = "#10b981";
            }
        })
        .catch(error => {
            console.error("Autosave error:", error);
        });
    }

    archiveForm.querySelectorAll("input, select, textarea").forEach(element => {
        if (element.type === "file") return;

        element.addEventListener("input", function() {
            clearTimeout(window.autosaveTimer);
            window.autosaveTimer = setTimeout(doAutosave, 2000);
        });
    });
});