// ----------------- Funções de Pacientes -----------------
document.addEventListener("DOMContentLoaded", function () {
    loadPacientes();

    const form = document.getElementById("form-novo-paciente");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const nome = form.nome.value;
        const cpf = form.cpf.value;
        const telefone = form.telefone.value;
        const email = form.email.value;

        const formData = new FormData();
        formData.append("nome", nome);
        formData.append("cpf", cpf);
        formData.append("telefone", telefone);
        formData.append("email", email);

        const id = form.dataset.id;
        let url = "/clinica/backend/create-paciente.php";
        if (id) {
            formData.append("id", id);
            url = "/clinica/backend/update-paciente.php";
        }

        const xhr = new XMLHttpRequest();
        xhr.open("POST", url, true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        alert(response.message);
                        form.reset();
                        form.removeAttribute("data-id");
                        loadPacientes();
                    } else {
                        document.getElementById("error-message").textContent = response.message;
                    }
                } catch (err) {
                    document.getElementById("error-message").textContent = "Erro inesperado.";
                }
            } else {
                document.getElementById("error-message").textContent = "Erro na comunicação com o servidor.";
            }
        };
        xhr.send(formData);
    });
});

function loadPacientes() {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "/clinica/backend/read-paciente.php", true);
    xhr.onload = function () {
        if (xhr.status === 200) {
            try {
                const pacientes = JSON.parse(xhr.responseText);
                const tbody = document.querySelector(".data-table tbody");
                tbody.innerHTML = "";

                pacientes.forEach(p => {
                    const row = document.createElement("tr");
                    row.innerHTML = `
                        <td>${p.nome}</td>
                        <td>${p.cpf}</td>
                        <td>${p.telefone}</td>
                        <td>${p.email}</td>
                        <td>
                            <a href="#" class="btn-small btn-blue" onclick="editPaciente(${p.id}, '${p.nome}', '${p.cpf}', '${p.telefone}', '${p.email}')">Editar</a>
                            <a href="#" class="btn-small btn-red" onclick="deletePaciente(${p.id})">Apagar</a>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            } catch (err) {
                document.getElementById("error-message").textContent = "Erro ao carregar pacientes.";
            }
        }
    };
    xhr.send();
}

function editPaciente(id, nome, cpf, telefone, email) {
    const form = document.getElementById("form-novo-paciente");
    form.nome.value = nome;
    form.cpf.value = cpf;
    form.telefone.value = telefone;
    form.email.value = email;
    form.dataset.id = id;
}

function deletePaciente(id) {
    if (!confirm("Deseja excluir este paciente?")) return;

    const xhr = new XMLHttpRequest();
    xhr.open("GET", "/clinica/backend/delete-paciente.php?id=" + id, true);
    xhr.onload = function () {
        if (xhr.status === 200) {
            const response = JSON.parse(xhr.responseText);
            if (response.success) {
                alert(response.message);
                loadPacientes();
            } else {
                document.getElementById("error-message").textContent = response.message;
            }
        }
    };
    xhr.send();
}