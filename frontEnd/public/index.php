<!doctype html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
  <link rel="icon" type="image/png" href="./assets/img/iconTodoList.svg" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

  <title>ToDoList (php)</title>
  <link rel="icon" type="image/png" href="./assets/img/iconTodoList.svg">
  <link rel="stylesheet" href="./assets/css/index.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
    rel="stylesheet">
</head>

<body class="d-flex justify-content-center align-items-center container-main ">
  <main class="container-md text-center rounded-5 m-3">
    <img class="img-fluid-sm text-center no-select w-50 w-md-25" draggable="false" src="./assets/img/logoTodolist.png"
      alt="" /> <br>
    <button class="btn btn-dark btn-lg m-2" id="btn-create-task"><svg xmlns="http://www.w3.org/2000/svg" width="32"
        height="32" fill="currentColor" stroke="currentColor" stroke-width="1" class="bi bi-plus" viewBox="0 0 16 16">
        <path
          d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4" />
      </svg> <strong>Criar Nova Nota</strong></button>
    <form action="" class="form myForm hidden">
      <div class="container-fluid d-flex justify-content-center align-items-center p-4 gap-2 flex-column">

        <div class="input-group input-group-lg div-input-title">
          <input type="text" class="form-control " placeholder="Insira sua task aqui" id="title-task" name="task" />
        </div>
        <div class="container-fluid">
          <textarea class="form-control-lg textarea  " id="Textarea" rows="8"></textarea>
        </div>
        <div class="d-flex flex-row gap-3">
          <button type="submit" class=" btn btn-warning btn-lg text-nowrap" id="btn-cancel-task">
            Cancelar nota
          </button>
          <button type="submit" class="btn-task btn btn-primary btn-lg text-nowrap">
            Criar nota
          </button>
        </div>
      </div>
    </form>
    <div class="task-area">

    </div>
  </main>
  <div class="position-absolute fixed-top div-question hidden">

    <div class=" card text-center " style=" width: 18rem;">
      <div class="card-body">
        <h5 class="card-title" id="alert-title"> TITULO AQUI</h5>
        <p class="card-text" id="alert-text">Deseja prosseguir com a</p>
        <div class="container d-flex gap-2 justify-content-center">

          <a href="#" class="btn btn-primary btn-task " id="no-continue">NÃO</a>
          <a href="#" class="btn btn-warning" id="yes-continue">SIM</a>

        </div>
      </div>
    </div>
  </div>

  <div class="position-absolute edit-modal fixed-top hidden">
  </div>

  <div id="card-sucess">
    <div class="alert alert-success  d-flex align-items-center" role="alert">

      <svg id="icon-sucess" xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor"
        class="bi flex-shrink-0 me-2" viewBox="0 0 16 16" role="img" aria-label="Success:">
        <path
          d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
      </svg>

      <div id="text-sucess">
        Operação concluida com sucesso!
      </div>
    </div>
  </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script type="module" src="assets/js/index.js"></script>

</html>