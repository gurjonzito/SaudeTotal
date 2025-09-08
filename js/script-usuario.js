document.addEventListener("DOMContentLoaded", function () {
    loadMedicos();

    const form = document.getElementById("form-novo-medico");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const nome = form.nome.value;
        const crm = form.crm.value;
        const especialidade = form.especialidade.value;
        const telefone = form.telefone.value;

        const formData = new FormData();
        formData.append("nome", nome);
        formData.append("crm", crm);
        formData.append("especialidade", especialidade);
        formData.append("telefone", telefone);

        const id = form.dataset.id;
        let url = "/clinica/backend/create-medico.php";
        if (id) {
            formData.append("id", id);
            url = "/clinica/backend/update-medico.php";
        }

        const xhr = new XMLHttpRequest();
        xhr.open("POST", url, true);
        xhr.onload = function () {
            const response = JSON.parse(xhr.responseText);
            if (response.success) {
                alert(response.message);
                form.reset();
                form.removeAttribute("data-id");
                loadMedicos();
            } else {
                document.getElementById("error-message").textContent = response.message;
            }
        };
        xhr.send(formData);
    });
});

function loadMedicos() {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "/clinica/backend/read-medico.php", true);
    xhr.onload = function () {
        const medicos = JSON.parse(xhr.responseText);
        const tbody = document.querySelector(".data-table tbody");
        tbody.innerHTML = "";

        medicos.forEach(m => {
            const row = document.createElement("tr");
            row.innerHTML = `
                <td>${m.nome}</td>
                <td>${m.crm}</td>
                <td>${m.especialidade}</td>
                <td>${m.telefone}</td>
                <td>
                    <a href="#" class="btn-small btn-blue" onclick="editMedico(${m.id}, '${m.nome}', '${m.crm}', '${m.especialidade}', '${m.telefone}')">Editar</a>
                    <a href="#" class="btn-small btn-red" onclick="deleteMedico(${m.id})">Apagar</a>
                </td>
            `;
            tbody.appendChild(row);
        });
    };
    xhr.send();
}

function editMedico(id, nome, crm, especialidade, telefone) {
    const form = document.getElementById("form-novo-medico");
    form.nome.value = nome;
    form.crm.value = crm;
    form.especialidade.value = especialidade;
    form.telefone.value = telefone;
    form.dataset.id = id;
}

function deleteMedico(id) {
    if (!confirm("Deseja excluir este médico?")) return;

    const xhr = new XMLHttpRequest();
    xhr.open("GET", "/clinica/backend/delete-medico.php?id=" + id, true);
    xhr.onload = function () {
        const response = JSON.parse(xhr.responseText);
        if (response.success) {
            alert(response.message);
            loadMedicos();
        } else {
            document.getElementById("error-message").textContent = response.message;
        }
    };
    xhr.send();
}
