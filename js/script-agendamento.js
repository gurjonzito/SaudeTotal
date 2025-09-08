document.addEventListener("DOMContentLoaded", function () {
    loadAgendamentos();

    const form = document.getElementById("form-novo-agendamento");

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const paciente = form.paciente.value;
        const medico = form.medico.value;
        const data = form.data.value;
        const horario = form.horario.value;
        const status = form.status.value;

        const formData = new FormData();
        formData.append("paciente", paciente);
        formData.append("medico", medico);
        formData.append("data", data);
        formData.append("horario", horario);
        formData.append("status", status);

        const id = form.dataset.id;
        let url = "/clinica/backend/create-agendamento.php";
        if (id) {
            formData.append("id", id);
            url = "/clinica/backend/update-agendamento.php";
        }

        const xhr = new XMLHttpRequest();
        xhr.open("POST", url, true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                const response = JSON.parse(xhr.responseText);
                if (response.success) {
                    alert(response.message);
                    form.reset();
                    form.removeAttribute("data-id");
                    loadAgendamentos();
                } else {
                    document.getElementById("error-message").textContent = response.message;
                }
            }
        };
        xhr.send(formData);
    });
});

function loadAgendamentos() {
    const xhr = new XMLHttpRequest();
    xhr.open("GET", "/clinica/backend/read-agendamento.php", true);
    xhr.onload = function () {
        if (xhr.status === 200) {
            const agendamentos = JSON.parse(xhr.responseText);
            const tbody = document.querySelector(".data-table tbody");
            tbody.innerHTML = "";

            agendamentos.forEach(a => {
                const row = document.createElement("tr");
                row.innerHTML = `
                    <td>${a.paciente}</td>
                    <td>${a.medico}</td>
                    <td>${a.data}</td>
                    <td>${a.horario}</td>
                    <td>${a.status}</td>
                    <td>
                        <a href="#" class="btn-small btn-blue" onclick="editAgendamento(${a.id}, '${a.paciente}', '${a.medico}', '${a.data}', '${a.horario}', '${a.status}')">Editar</a>
                        <a href="#" class="btn-small btn-red" onclick="deleteAgendamento(${a.id})">Apagar</a>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }
    };
    xhr.send();
}

function editAgendamento(id, paciente, medico, data, horario, status) {
    const form = document.getElementById("form-novo-agendamento");
    form.paciente.value = paciente;
    form.medico.value = medico;
    form.data.value = data;
    form.horario.value = horario;
    form.status.value = status;
    form.dataset.id = id;
}

function deleteAgendamento(id) {
    if (!confirm("Deseja excluir este agendamento?")) return;

    const xhr = new XMLHttpRequest();
    xhr.open("GET", "/clinica/backend/delete-agendamento.php?id=" + id, true);
    xhr.onload = function () {
        const response = JSON.parse(xhr.responseText);
        if (response.success) {
            alert(response.message);
            loadAgendamentos();
        } else {
            document.getElementById("error-message").textContent = response.message;
        }
    };
    xhr.send();
}