document.addEventListener("DOMContentLoaded", function () {
    var navToggle = document.getElementById("navToggle");
    var navLinks = document.getElementById("navLinks");
    if (navToggle && navLinks) {
        navToggle.addEventListener("click", function () {
            navLinks.classList.toggle("open");
        });
    }

    var savedTheme = localStorage.getItem("ov-theme");
    if (savedTheme) {
        document.documentElement.setAttribute("data-theme", savedTheme);
    }

    initUploadZone();
    initShareForm();
});

function setTheme(t) {
    document.documentElement.setAttribute("data-theme", t);
    localStorage.setItem("ov-theme", t);
    var xhr = new XMLHttpRequest();
    xhr.open("POST", "/settings/theme", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
    xhr.send("theme=" + encodeURIComponent(t) + "&_csrf=" + encodeURIComponent(getCsrf()));
}

function getCsrf() {
    var meta = document.querySelector('meta[name="csrf-token"]');
    if (meta) return meta.getAttribute("content");
    var inp = document.querySelector('input[name="_csrf"]');
    if (inp) return inp.value;
    return "";
}

function initUploadZone() {
    var zone = document.getElementById("uploadZone");
    var input = document.getElementById("fileInput");
    var form = document.getElementById("uploadForm");
    if (!zone || !input) return;

    zone.addEventListener("click", function (e) {
        if (e.target.tagName !== "BUTTON") input.click();
    });

    zone.addEventListener("dragover", function (e) {
        e.preventDefault();
        zone.classList.add("dragover");
    });

    zone.addEventListener("dragleave", function () {
        zone.classList.remove("dragover");
    });

    zone.addEventListener("drop", function (e) {
        e.preventDefault();
        zone.classList.remove("dragover");
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            doUpload(input.files);
        }
    });

    input.addEventListener("change", function () {
        if (input.files.length) doUpload(input.files);
    });

    if (form) {
        form.addEventListener("submit", function (e) {
            e.preventDefault();
            if (input.files.length) {
                doUpload(input.files);
            }
        });
    }
}

function doUpload(files) {
    var form = document.getElementById("uploadForm");
    var progress = document.getElementById("uploadProgress");
    var fill = document.getElementById("progressFill");
    var label = document.getElementById("progressLabel");
    if (!form) return;

    var csrf = getCsrf();
    if (!csrf) {
        if (label) label.textContent = "Error: missing security token. Refresh the page.";
        if (progress) progress.style.display = "block";
        return;
    }

    var fd = new FormData();
    fd.append("_csrf", csrf);
    fd.append("MAX_FILE_SIZE", "104857600");
    for (var i = 0; i < files.length; i++) {
        fd.append("files[]", files[i]);
    }

    if (progress) {
        progress.style.display = "block";
        if (fill) fill.style.width = "0%";
    }

    var xhr = new XMLHttpRequest();
    xhr.open("POST", "/upload", true);
    xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");

    xhr.upload.onprogress = function (e) {
        if (e.lengthComputable) {
            var pct = Math.round((e.loaded / e.total) * 100);
            if (fill) fill.style.width = pct + "%";
            if (label) label.textContent = "Uploading... " + pct + "%";
        }
    };

    xhr.onload = function () {
        if (xhr.status === 200) {
            try {
                var res = JSON.parse(xhr.responseText);
                if (res.success) {
                    if (label) label.textContent = "Upload complete! " + (res.uploaded ? res.uploaded.length : 0) + " file(s).";
                    setTimeout(function () { location.reload(); }, 800);
                    return;
                }
                if (res.error) {
                    if (label) label.textContent = res.error;
                } else {
                    if (label) label.textContent = "Upload failed. Try again.";
                }
            } catch (err) {
                if (label) label.textContent = "Upload failed (invalid response).";
            }
        } else if (xhr.status === 302) {
            if (label) label.textContent = "Session expired. Refreshing...";
            setTimeout(function () { location.reload(); }, 500);
            return;
        } else {
            if (label) label.textContent = "Upload failed (HTTP " + xhr.status + "). Try again.";
        }
        setTimeout(function () {
            if (progress) progress.style.display = "none";
        }, 4000);
    };

    xhr.onerror = function () {
        if (label) label.textContent = "Upload failed. Check your connection.";
        setTimeout(function () {
            if (progress) progress.style.display = "none";
        }, 3000);
    };

    xhr.send(fd);
}

function initShareForm() {
    var form = document.getElementById("shareForm");
    if (!form) return;

    form.addEventListener("submit", function (e) {
        e.preventDefault();
        var fd = new FormData(form);
        var csrf = getCsrf();
        if (csrf) fd.set("_csrf", csrf);

        var resultEl = document.getElementById("shareResult");
        var linkInput = document.getElementById("shareLink");

        var xhr = new XMLHttpRequest();
        xhr.open("POST", form.action, true);
        xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");

        xhr.onload = function () {
            if (xhr.status === 200) {
                try {
                    var data = JSON.parse(xhr.responseText);
                    if (data.success) {
                        if (resultEl) resultEl.style.display = "block";
                        if (linkInput) linkInput.value = data.url;
                        form.style.display = "none";
                        return;
                    }
                    if (data.error) {
                        alert(data.error);
                    }
                } catch (err) {}
            } else if (xhr.status === 302) {
                alert("Session expired. Please refresh the page.");
            } else {
                alert("Failed to create share link. (HTTP " + xhr.status + ")");
            }
        };

        xhr.onerror = function () {
            alert("Failed to create share link. Check your connection.");
        };

        xhr.send(fd);
    });
}

function openShareModal(fileId, fileName) {
    var modal = document.getElementById("shareModal");
    var form = document.getElementById("shareForm");
    var nameEl = document.getElementById("shareFileName");
    var resultEl = document.getElementById("shareResult");
    if (!modal || !form) return;

    form.action = "/file/" + fileId + "/share";
    if (nameEl) nameEl.textContent = fileName;
    if (resultEl) resultEl.style.display = "none";
    form.style.display = "block";
    modal.classList.add("open");
}

function closeShareModal() {
    var modal = document.getElementById("shareModal");
    if (modal) modal.classList.remove("open");
}

function copyShareLink() {
    var input = document.getElementById("shareLink");
    if (!input) return;
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(input.value).catch(function () {
        document.execCommand("copy");
    });
    var btn = input.nextElementSibling;
    if (btn) {
        var orig = btn.textContent;
        btn.textContent = "Copied!";
        setTimeout(function () { btn.textContent = orig; }, 2000);
    }
}
