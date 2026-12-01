/* Menu aktif otomatis, tabel responsif, popup card, cegah klik ganda */
(function () {
    "use strict";

    /* 1. Tandai menu sesuai halaman yang sedang dibuka */
    var path = location.pathname.replace(/\/+$/, "") || "/";
    var best = null,
        bestLen = -1;
    document.querySelectorAll(".sidebar .nav-link").forEach(function (a) {
        var p = a.pathname.replace(/\/+$/, "") || "/";
        if ((path === p || path.indexOf(p + "/") === 0) && p.length > bestLen) {
            best = a;
            bestLen = p.length;
        }
    });
    if (best) {
        best.classList.add("active");
        best.setAttribute("aria-current", "page");
        if (
            window.matchMedia("(max-width: 991.98px)").matches &&
            best.scrollIntoView
        ) {
            best.scrollIntoView({ inline: "center", block: "nearest" });
        }
    }

    /* 2. Tabel responsif: isi data-label dari judul kolom */
    document.querySelectorAll(".main-content table").forEach(function (table) {
        var heads = Array.prototype.map.call(
            table.querySelectorAll("thead th"),
            function (th) {
                return th.textContent.trim();
            },
        );
        table.querySelectorAll("tbody tr").forEach(function (tr) {
            Array.prototype.forEach.call(tr.children, function (td, i) {
                if (
                    td.tagName === "TD" &&
                    !td.hasAttribute("colspan") &&
                    heads[i]
                ) {
                    td.setAttribute("data-label", heads[i]);
                }
            });
        });
        table.classList.add("table-stack");
    });

    /* 3. Popup berbentuk card (sukses / error / validasi) */
    var stack = null;
    function getStack() {
        if (!stack) {
            stack = document.createElement("div");
            stack.className = "toast-stack";
            stack.setAttribute("role", "status");
            stack.setAttribute("aria-live", "polite");
            document.body.appendChild(stack);
        }
        return stack;
    }

    function showCard(opts) {
        var ok = opts.type === "success";
        var card = document.createElement("div");
        card.className =
            "toast-card " + (ok ? "toast-success" : "toast-danger");

        var icon = document.createElement("div");
        icon.className = "toast-icon";
        icon.textContent = ok ? "\u2713" : "!";

        var body = document.createElement("div");
        body.className = "toast-body";
        var title = document.createElement("strong");
        title.className = "toast-title";
        title.textContent =
            opts.title || (ok ? "Berhasil" : "Terjadi kesalahan");
        body.appendChild(title);

        if (opts.items && opts.items.length > 1) {
            var ul = document.createElement("ul");
            opts.items.forEach(function (t) {
                var li = document.createElement("li");
                li.textContent = t;
                ul.appendChild(li);
            });
            body.appendChild(ul);
        } else {
            var txt = document.createElement("div");
            txt.className = "toast-text";
            txt.textContent =
                opts.items && opts.items.length
                    ? opts.items[0]
                    : opts.text || "";
            body.appendChild(txt);
        }

        var close = document.createElement("button");
        close.type = "button";
        close.className = "btn-close";
        close.setAttribute("aria-label", "Tutup");

        var bar = document.createElement("div");
        bar.className = "toast-bar";
        bar.style.animationDuration = opts.ms + "ms";

        card.appendChild(icon);
        card.appendChild(body);
        card.appendChild(close);
        card.appendChild(bar);
        getStack().appendChild(card);

        var gone = false;
        function dismiss() {
            if (gone) return;
            gone = true;
            card.classList.add("toast-out");
            setTimeout(function () {
                card.remove();
            }, 250);
        }
        card.__dismiss = dismiss;
        close.addEventListener("click", dismiss);
        bar.addEventListener("animationend", dismiss); // hilang saat garis waktu habis (jeda saat di-hover)
    }

    var hasValidationList = false;
    document.querySelectorAll(".alert").forEach(function (el) {
        var ok = el.classList.contains("alert-success");
        var items = [];
        var lis = el.querySelectorAll("li");
        if (lis.length) {
            hasValidationList = true;
            lis.forEach(function (li) {
                items.push(li.textContent.trim());
            });
        } else if (el.querySelectorAll(":scope > div").length) {
            hasValidationList = true;
            el.querySelectorAll(":scope > div").forEach(function (d) {
                items.push(d.textContent.trim());
            });
        } else {
            items.push(el.textContent.trim());
        }
        el.remove(); // hilangkan alert statis, diganti card
        showCard({
            type: ok ? "success" : "danger",
            title: ok
                ? "Berhasil"
                : items.length > 1
                  ? "Periksa kembali isian Anda"
                  : "Terjadi kesalahan",
            items: items,
            ms: ok ? 5000 : 9000,
        });
    });

    // Halaman yang hanya punya pesan di bawah kolom: kumpulkan jadi satu card
    var fieldErrors = document.querySelectorAll(
        ".main-content .invalid-feedback",
    );
    if (fieldErrors.length && !hasValidationList) {
        var msgs = [];
        fieldErrors.forEach(function (f) {
            msgs.push(f.textContent.trim());
        });
        showCard({
            type: "danger",
            title: "Periksa kembali isian Anda",
            items: msgs,
            ms: 9000,
        });
    }
    if (fieldErrors.length) document.body.classList.add("has-toast");

    document.addEventListener("keydown", function (e) {
        // Esc menutup semua card
        if (e.key !== "Escape" || !stack) return;
        stack.querySelectorAll(".toast-card").forEach(function (c) {
            if (c.__dismiss) c.__dismiss();
        });
    });

    /* 4. Cegah klik ganda saat kirim formulir */
    document.addEventListener("submit", function (e) {
        if (e.defaultPrevented) return;
        var btn = e.target.querySelector('button:not([type="button"])');
        if (!btn) return;
        setTimeout(function () {
            btn.disabled = true;
            btn.setAttribute("data-busy", "1");
        }, 0);
    });
    window.addEventListener("pageshow", function () {
        document.querySelectorAll("button[data-busy]").forEach(function (b) {
            b.disabled = false;
            b.removeAttribute("data-busy");
        });
    });
})();
