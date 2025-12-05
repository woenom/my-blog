<header id="logout-header" class="bg-light p-3 mb-3 border-bottom fixed-top" style="<?php echo $isUserLoggedIn ? 'display: none;' : 'display: block;'; ?>">
    <div class="container">
      <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
        <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 link-body-emphasis text-decoration-none">
          <svg class="bi me-2" width="40" height="32" role="img" aria-label="Bootstrap"><use xlink:href="#bootstrap"></use></svg>
        </a>

        <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
          <button type="button" class="nav-link px-2 link-body-emphasis" data-bs-toggle="modal" data-bs-target="#registration">Регистрация</button>
          <button type="button" class="nav-link px-2 link-body-emphasis" data-bs-toggle="modal" data-bs-target="#auth">Войти</button>
        </ul>

        <form class="col-12 col-lg-auto mb-3 mb-lg-0 me-lg-3" role="search">
          <input type="search" class="form-control" placeholder="Поиск..." aria-label="Поиск">
        </form>
      </div>
    </div>
  </header>
  <header id="login-header" class="bg-light p-3 mb-3 border-bottom fixed-top" style="<?php echo $isUserLoggedIn ? 'display: block;' : 'display: none;'; ?>">
    <div class="container">
      <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
        <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 link-body-emphasis text-decoration-none">
          <svg class="bi me-2" width="40" height="32" role="img" aria-label="Bootstrap"><use xlink:href="#bootstrap"></use></svg>
        </a>

        <form class="col-12 col-lg-auto mb-3 mb-lg-0 me-lg-3" role="search">
          <input type="search" class="form-control" placeholder="Поиск..." aria-label="Поиск">
        </form>

        <div class="dropdown text-end">
          <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="https://github.com/mdo.png" alt="mdo" width="32" height="32" class="rounded-circle">
          </a>
          <ul class="dropdown-menu text-small" style="">
            <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#post_form">Новый пост</button>
            <li><a class="dropdown-item" href="">Новый пост +</a></li>
            <li><a class="dropdown-item" href="">Настройки</a></li>
            <li><a class="dropdown-item" href="">Профиль</a></li>
            <li><hr class="dropdown-divider"></li>
            <form action="" method="post">
            <button name="logout-submit" class="dropdown-item" id="logout-submit" style="display: block;">Выйти</button>
            </form>
          </ul>
        </div>
      </div>
    </div>
  </header>  