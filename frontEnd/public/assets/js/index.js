import { createTask, objTask, TaskManager } from "./task.js";
const form = document.querySelector(".myForm");
const manager = new TaskManager();
const btnCreateTask = document.querySelector("#btn-create-task");
const btnCancelTask = document.querySelector("#btn-cancel-task");
renderTask("list");
btnCreateTask.onclick = () => {
  console.log("OK");
  form.classList.remove("hidden");
  btnCreateTask.classList.add("hidden");
  disableTaskArea();
  disableBody();
};
btnCancelTask.onclick = () => {
  console.log("OK");
  form.classList.add("hidden");
  btnCreateTask.classList.remove("hidden");
  disableBody();
  disableTaskArea();
};
form.addEventListener("submit", (e) => {
  e.preventDefault();
  const title = form.querySelector("#title-task").value.trim();
  const content = form.querySelector("#Textarea").value.trim();
  const task = manager.add(title, content);

  form.reset();
});

document.addEventListener("click", function (event) {
  if (event.target.classList.contains("btn-delete")) {
    const taskId = event.target.dataset.noteId;
    console.log("btn-delete " + taskId);
    modalDelete(taskId);
  } else if (event.target.closest(".btn-save-task")) {
    const taskId = document.querySelector(".container-form-edit");
    console.log("Pegando o ID aqui" + taskId.dataset.noteId);
    updateTask(taskId.dataset.noteId);
    console.log("salvado..." + taskId.dataset.noteId);
  } else if (event.target.classList.contains("btn-task")) {
    console.log("btn-save ");
    createTask();
  } else if (event.target.classList.contains("btn-copy")) {
    const card = event.target.closest(".group-content");

    modalCopy(card, true);
  } else if (event.target.classList.contains("btn-edit")) {
    const card = event.target.closest(".group-content");
    const taskId = card.dataset.noteId;

    console.log("btn-edit " + taskId + " ID ");
    editTask(taskId);
  } else if (event.target.classList.contains("btn-cancel-edit")) {
    const taskId = event.target.dataset.noteId;
    const editModal = document.querySelector(".form-edit");
    editModal.remove();
    closeModal(".edit-modal");
  }

  if (event.target.type === "checkbox") {
    const card = event.target.closest(".group-content");
    const taskId = card.dataset.noteId;
    disableTask(taskId);
  }

  if (event.target.classList.contains("div-question")) {
    closeModal(".div-question");
  } else if (event.target.classList.contains("form-edit")) {
    closeModal(".edit-modal");
  }

  if (event.target.id == "no-continue") {
    closeModal(".div-question");
  }
  // console.log(event.target);
});

function modalDelete(taskId) {
  const title = "DELETAR NOTA";
  const text = "Deseja realmente apagar definitivamente essa nota?";
  setValuesTags(title, text, false);
}

function modalCopy(card, copy) {
  setValuesTags(
    "COPIAR NOTA",
    "Deseja copiar o conteúdo dessa nota para sua area de transferencia?",
    false,
  );
  console.log("CARD " + card);
  const btn = document.querySelector("#yes-continue");

  if (copy) {
    btn.onclick = async () => {
      try {
        const content = card.querySelector(".text-task").textContent.trim();
        await navigator.clipboard.writeText(content);
        closeModal(".div-question");
        seeAlert("Task copiada com sucesso!");
      } catch (err) {
        console.error("Clipboard error:", err);
      }
    };
  }
}

function setValuesTags(title, text, isEdit) {
  if (isEdit == true) {
    const tagTitle = document.querySelector("#title-task-edit");
    const tagText = document.querySelector("#text-area-edit");

    tagTitle.value = title;
    tagText.value = text;
    disableBody();
  } else if (isEdit === false) {
    const divQuestion = document.querySelector(".div-question");

    const tagTitle = document.querySelector("#alert-title");
    const tagText = document.querySelector("#alert-text");

    divQuestion.classList.remove("hidden");
    tagTitle.textContent = title;
    tagText.textContent = text;
    disableBody();
  }
}

function closeModal(classDiv) {
  console.log(classDiv);
  console.log("close modal");
  const DivSelected = document.querySelector(classDiv);

  if (!DivSelected.classList.contains("hidden")) {
    DivSelected.classList.add("hidden");
  } else {
    DivSelected.classList.remove("hidden");
  }
  disableBody();
}

function disableTask(taskId) {
  const task = document.querySelector(`[data-note-id="${taskId}"]`);
  //console.log(task);
  //console.log("filho " + task.children[1]);

  if (!task) return;
  const titleAndContent = task.children[0];

  if (!task.classList.contains("task-off")) {
    task.classList.add("task-off");
    titleAndContent.classList.add("content-off");
  } else {
    task.classList.remove("task-off");
    titleAndContent.classList.remove("content-off");
  }
}

function disableBody() {
  const tagBody = document.body;
  window.scrollTo(0, 0);

  if (!tagBody.classList.contains("body-no-overflow")) {
    tagBody.classList.add("body-no-overflow");
  } else {
    tagBody.classList.remove("body-no-overflow");
  }
}

function editTask(taskId) {
  //busca no banco
  const editModal = document.querySelector(".edit-modal");

  editModal.innerHTML = "";

  const modaFormEdit = document.createElement("form");

  modaFormEdit.classList.add("form", "form-edit", "p-3");

  editModal.classList.remove("hidden"); // abrir

  disableBody();

  modaFormEdit.innerHTML = `<div
  class="container-fluid container-form-edit d-flex justify-content-center rounded-3 align-items-center pt-5 pb-5 gap-2 flex-column text-center"
  data-note-id="${taskId}" id="modal-edit">
  <div id="group-title-description">
    <div id="group-title-modal-edit">
    <div id="group-title-left">

      <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor" stroke="currentColor"
        stroke-width="0.5" color="#6e2afc" class="bi bi-pencil" viewBox="0 0 16 16">
  <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325"/>
</svg>


      <h1 id="title-edit">Editando Nota</h1>
      </div>
      <div>
        <p>Atualize as informações da sua tarefa</p>
      </div>
    </div>
  </div>

  <div id=group-title class="input-group input-group-edit input-group-lg div-input-title-edit">
    <h4>TITULO</h4>
    <input type="text" class="form-control " placeholder="Título da sua nota aqui..." id="title-task-edit"
      name="task" />

  </div>

  <div class="container-fluid " id="div-text-area">
    <h4>DESCRIÇÃO</h4>
    <textarea class="form-control-lg textarea " id="text-area-edit" rows="8"
      placeholder="Texto da nota aqui..."></textarea>
  </div>
  <div class="d-flex gap-3" id="group-btn-edit">
    <button type="button" class="btn btn-cancel btn-lg text-nowrap btn-cancel-edit">
      Cancelar
    </button>
    <button type="button" class=" btn btn-primary btn-lg text-nowrap btn-save-task btn-task-styled-primary">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-floppy"
        viewBox="0 0 16 16">
        <path d="M11 2H9v3h2z" />
        <path
          d="M1.5 0h11.586a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 14.5v-13A1.5 1.5 0 0 1 1.5 0M1 1.5v13a.5.5 0 0 0 .5.5H2v-4.5A1.5 1.5 0 0 1 3.5 9h9a1.5 1.5 0 0 1 1.5 1.5V15h.5a.5.5 0 0 0 .5-.5V2.914a.5.5 0 0 0-.146-.353l-1.415-1.415A.5.5 0 0 0 13.086 1H13v4.5A1.5 1.5 0 0 1 11.5 7h-7A1.5 1.5 0 0 1 3 5.5V1H1.5a.5.5 0 0 0-.5.5m3 4a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5V1H4zM3 15h10v-4.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5z" />
      </svg>
      Salvar
    </button>
  </div>
</div>`;

  editModal.appendChild(modaFormEdit);
  setValueModalEdit(taskId);
}

async function updateTask(taskId) {
  try {
    const tagTitle = document.querySelector("#title-task-edit");
    const tagText = document.querySelector("#text-area-edit");

    const dados = {
      id: taskId,
      titulo: tagTitle.value,
      descricao: tagText.value,
      realizada: 0,
    };
    const updateTask = await fetch("/api.php?action=update", {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(dados),
    });

    if (!updateTask.ok) {
      throw new Error(`Erro no servidor: Status ${updateTask.status}`);
    }
    const response = await updateTask.json();
    console.log("Resposta da API:", response);
    if (response.success) {
      closeModal(".edit-modal");
      renderTask("list");
      seeAlert(response.message);
    } else {
      alert("ERRO: " + response.message);
    }
  } catch (error) {
    console.error("Erro: ", error);
  }
}
async function setValueModalEdit(IdTask) {
  try {
    const response = await fetch(`/api.php?action=show&id=${IdTask}`);
    const dados = await response.json();

    setValuesTags(dados.titulo, dados.descricao, true);

    console.warn(dados.titulo);
  } catch (error) {
    console.error("Erro: ", error);
  }
}

function disableTaskArea() {
  const taskArea = document.querySelector(".task-area");
  taskArea.classList.toggle("hidden");
}

async function renderTask(type) {
  try {
    const response = await fetch(`/api.php?action=${type}`);

    const dados = await response.json();
    //busca no banco
    const taskArea = document.querySelector(".task-area");

    taskArea.innerHTML = "";

    dados.forEach((dado) => {
      const allTask = document.createElement("div");
      const titleTask = document.createElement("h1");
      const textTask = document.createElement("p");
      console.log(dado.titulo);

      textTask.classList.add("text-task");

      allTask.innerHTML = `
      <div class="card mb-3 bg-secondary-subtle">
        <div class="group-content card-body d-flex  flex-column align-items-center justify-content-between" data-note-id="${dado.id}">

          <div class="container d-flex align-items-start flex-column ">

            <h4>${dado.titulo}</h4>
            <p class="text-task" ">
            ${dado.descricao}
            </p>
          </div>
          <div class="container group-options">

            <a>
              <span class="material-symbols-outlined btn-copy"  ">
                content_copy
              </span>
            </a>
            <a>
              <span class="material-symbols-outlined btn-delete" ">
                delete
              </span>

            </a>

            <a>
              <span class="material-symbols-outlined btn-edit" ">
                edit_document
              </span>
            </a>



            <input class="form-check-input check-option" type="checkbox" id="checkboxNoLabel" value="" aria-label="..."
              style="border: var(--bs-border-width) solid #a4a4a4"" />

          </div>
        </div>
      </div>`;
      taskArea.appendChild(allTask);
    });
  } catch (error) {
    console.error("Erro:", error);
  }
}

function seeAlert(mensagem) {
  const cardDiv = document.getElementById("card-sucess");
  const textoDiv = cardDiv.querySelector("#text-sucess"); // Pega a div do texto

  if (mensagem) {
    textoDiv.textContent = mensagem;
  }

  cardDiv.classList.add("see");

  setTimeout(() => {
    cardDiv.classList.remove("see");
  }, 3500);
}
