<script>
    (async () => {
        const tbody = document.getElementById("programs-tbody");
        const countEl = document.getElementById("programs-count");
        const emptyEl = document.getElementById("programs-empty");
        const tableWrap = document.getElementById("programs-table-wrap");
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || "";
        const apiUrl = @json(url('/api/programs'));
        const editTemplate = @json(route('programs.edit', ['id' => '__ID__']));
        const deleteTemplate = @json(route('programs.destroy', ['id' => '__ID__']));

        if (!tbody) return;

        try {
            const res = await fetch(apiUrl, {
                credentials: "same-origin",
                headers: { "Accept": "application/json" }
            });
            if (!res.ok) throw new Error("Gagal mengambil data program");

            const data = await res.json();
            const programs = Array.isArray(data.programs) ? data.programs : [];
            if (countEl) countEl.textContent = `${programs.length} Program tersimpan`;

            if (programs.length === 0) {
                tableWrap?.classList.add("hidden");
                emptyEl?.classList.remove("hidden");
                return;
            }

            tbody.textContent = "";
            programs.forEach((prog, index) => {
                const tr = document.createElement("tr");
                tr.className = "border-t border-[#E5E5E5] hover:bg-[#F9F9F9] transition-colors";

                const tdNo = document.createElement("td");
                tdNo.className = "px-4 py-3 text-[#555] text-center";
                tdNo.textContent = String(index + 1);

                const tdNama = document.createElement("td");
                tdNama.className = "px-4 py-3 font-semibold text-[#222]";
                tdNama.textContent = prog.nama ?? "";

                const tdDesc = document.createElement("td");
                tdDesc.className = "px-4 py-3 text-[#555] max-w-[360px]";
                const spanDesc = document.createElement("span");
                spanDesc.className = "line-clamp-2";
                spanDesc.textContent = prog.deskripsi ?? "";
                tdDesc.appendChild(spanDesc);

                const tdAksi = document.createElement("td");
                tdAksi.className = "px-4 py-3";
                const actions = document.createElement("div");
                actions.className = "flex items-center justify-center gap-2 flex-wrap";

                const editLink = document.createElement("a");
                editLink.href = editTemplate.replace("__ID__", String(prog.id));
                editLink.className = "font-display px-4 py-1 text-[0.85rem] uppercase text-white bg-[#006A8B] rounded-full transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#005070] focus-visible:outline-3 focus-visible:outline-[#C42B6F]";
                editLink.textContent = "Edit";

                const delForm = document.createElement("form");
                delForm.action = deleteTemplate.replace("__ID__", String(prog.id));
                delForm.method = "POST";
                delForm.addEventListener("submit", (e) => {
                    if (!confirm(`Hapus program «${prog.nama ?? ""}»?`)) {
                        e.preventDefault();
                    }
                });

                const csrfInput = document.createElement("input");
                csrfInput.type = "hidden";
                csrfInput.name = "_token";
                csrfInput.value = csrf;

                const delBtn = document.createElement("button");
                delBtn.type = "submit";
                delBtn.className = "font-display px-4 py-1 text-[0.85rem] uppercase text-white bg-[#C42B6F] rounded-full cursor-pointer transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#d93a82] focus-visible:outline-3 focus-visible:outline-[#C42B6F]";
                delBtn.textContent = "Hapus";

                delForm.append(csrfInput, delBtn);
                actions.append(editLink, delForm);
                tdAksi.appendChild(actions);
                tr.append(tdNo, tdNama, tdDesc, tdAksi);
                tbody.appendChild(tr);
            });
        } catch (err) {
            if (countEl) countEl.textContent = "Gagal memuat";
            tbody.textContent = "";
            const tr = document.createElement("tr");
            const td = document.createElement("td");
            td.colSpan = 4;
            td.className = "px-4 py-8 text-center text-[#B42318]";
            td.textContent = "Gagal memuat data program dari API. Silakan muat ulang halaman.";
            tr.appendChild(td);
            tbody.appendChild(tr);
        }
    })();
</script>
