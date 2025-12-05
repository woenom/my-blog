<?php 
session_start();
$isUserLoggedIn = isset($_SESSION['user_id']);
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Мой личный блог</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
  </head>
  <body data-user-logged-in="<?php echo $isUserLoggedIn ? 'true' : 'false'; ?>">
    <!--  Header  -->
      <?php  
      include 'src/views/partials/header.php';
      ?>
      <form action="" method="post">
      <?php
      include 'src/views/auth/registration.html';
      ?>
      </form>
      <form action="" method="post">
      <?php
      include 'src/views/auth/login.html';
      ?>
      </form>
      <form action="" method="post">
      <?php
      include 'src/views/posts/post_form.html';
      ?>
      </form>
  	<?php
    include 'src/services/post-create-service.php';
    include 'src/services/comment-create-service.php';
    include 'src/services/registration-service.php';
    include 'src/services/login-service.php';
    include 'src/services/logout.php';
    ?>
    <!--  Content  -->
    <div class="pt-5 mt-5 mx-auto" style="width: 50%;padding-bottom: 10%;">

    <div id="posts-container">
        <!-- Посты будут загружаться сюда -->
    </div>

    <div id="loading-indicator" class="loading">
        Загрузка постов...
    </div>
      <?php
      echo $message;
      ?>
    </div>
    <script>
      const postsContainer = document.getElementById('posts-container');
      const loadingIndicator = document.getElementById('loading-indicator');
      let offset = 0; // Текущий офсет для запроса к базе данных
      const limit = 10; // Количество постов за один запрос
      let isLoading = false; // Флаг, чтобы избежать множественных одновременных запросов
      let isLastPage = false; // Флаг, чтобы знать, когда больше нет постов

      function handleLike(postId) {
        console.log(`Пользователь лайкнул пост с ID: ${postId}`);
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'src/services/like_handler.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
              console.log('лайк передан');
              console.log('Ответ сервера:', xhr.responseText); // Выведет тело ответа
              console.log('Статус ответа:', xhr.status);
              console.log('Заголовки ответа:', xhr.getAllResponseHeaders());
            } else if (xhr.readyState === 4) {
                console.error('Произошла ошибка сервера:', xhr.status);
                console.error('Ответ сервера при ошибке:', xhr.responseText);
            }
        };
        xhr.send('postId=' + postId);
      }
      function handleDislike(postId) {
        console.log(`Пользователь лайкнул пост с ID: ${postId}`);
        const xhr = new XMLHttpRequest();
        xhr.open('POST', 'src/services/dislike_handler.php', true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4 && xhr.status === 200) {
              console.log('дизлайк передан');
              console.log('Ответ сервера:', xhr.responseText); // Выведет тело ответа
              console.log('Статус ответа:', xhr.status);
              console.log('Заголовки ответа:', xhr.getAllResponseHeaders());
            } else if (xhr.readyState === 4) {
                console.error('Произошла ошибка сервера:', xhr.status);
                console.error('Ответ сервера при ошибке:', xhr.responseText);
            }
        };
        xhr.send('postId=' + postId);
      }

      /**
       * Загружает посты с сервера.
       */
      async function loadPosts() {
          if (isLoading || isLastPage) {
              return; // Не загружаем, если уже идет загрузка или достигнут конец
          }

          isLoading = true;
          loadingIndicator.style.display = 'block'; // Показываем индикатор загрузки

          try {
              const response = await fetch(`src/services/load_posts.php?offset=${offset}&limit=${limit}`);
              const posts = await response.json();

              if (posts.length === 0) {
                  isLastPage = true; // Больше постов нет
                  loadingIndicator.textContent = 'Все посты загружены.';
                  loadingIndicator.style.display = 'block'; // Оставляем сообщение о конце
                  return;
              }

              // Создаем и добавляем HTML для каждого поста
              for (const post of posts) {
                  const comments_response = await fetch(`src/services/load_comments.php?post_id=${post.id}`);
                  const comments = await comments_response.json();
                  let commentsHTML = '';
                  commentsHTML = comments.map(comment =>`
                    <div class="bg-dark bg-gradient text-white p-3 rounded mb-3 comment-item">
                      <p class="mb-1"><strong>${comment.login}</strong></p>
                      <p class="mb-2">
                        ${comment.text}
                      </p>
                      <small class="text-light">${comment.created_at}</small>
                    </div>
                  `).join('');
                  const postElement = document.createElement('div');
                  postElement.classList.add('post');
                  postElement.innerHTML = `
                      <div class="p-4 p-md-5 mb-4 text-white rounded bg-dark">
                        <div class="col-md-6 px-0">
                          <h1 class="display-4 fst-italic">${post.title}</h1>
                          <p class="lead my-3">${post.content}</p>
                          ${post.likes}
                          <button type="button" id="post-like-button" class="btn btn-outline-secondary" data-post-id="${post.id}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-hand-thumbs-up" viewBox="0 0 16 16">
                              <path d="M8.864.046C7.908-.193 7.02.53 6.956 1.466c-.072 1.051-.23 2.016-.428 2.59-.125.36-.479 1.013-1.04 1.639-.557.623-1.282 1.178-2.131 1.41C2.685 7.288 2 7.87 2 8.72v4.001c0 .845.682 1.464 1.448 1.545 1.07.114 1.564.415 2.068.723l.048.03c.272.165.578.348.97.484.397.136.861.217 1.466.217h3.5c.937 0 1.599-.477 1.934-1.064a1.86 1.86 0 0 0 .254-.912c0-.152-.023-.312-.077-.464.201-.263.38-.578.488-.901.11-.33.172-.762.004-1.149.069-.13.12-.269.159-.403.077-.27.113-.568.113-.857 0-.288-.036-.585-.113-.856a2 2 0 0 0-.138-.362 1.9 1.9 0 0 0 .234-1.734c-.206-.592-.682-1.1-1.2-1.272-.847-.282-1.803-.276-2.516-.211a10 10 0 0 0-.443.05 9.4 9.4 0 0 0-.062-4.509A1.38 1.38 0 0 0 9.125.111zM11.5 14.721H8c-.51 0-.863-.069-1.14-.164-.281-.097-.506-.228-.776-.393l-.04-.024c-.555-.339-1.198-.731-2.49-.868-.333-.036-.554-.29-.554-.55V8.72c0-.254.226-.543.62-.65 1.095-.3 1.977-.996 2.614-1.708.635-.71 1.064-1.475 1.238-1.978.243-.7.407-1.768.482-2.85.025-.362.36-.594.667-.518l.262.066c.16.04.258.143.288.255a8.34 8.34 0 0 1-.145 4.725.5.5 0 0 0 .595.644l.003-.001.014-.003.058-.014a9 9 0 0 1 1.036-.157c.663-.06 1.457-.054 2.11.164.175.058.45.3.57.65.107.308.087.67-.266 1.022l-.353.353.353.354c.043.043.105.141.154.315.048.167.075.37.075.581 0 .212-.027.414-.075.582-.05.174-.111.272-.154.315l-.353.353.353.354c.047.047.109.177.005.488a2.2 2.2 0 0 1-.505.805l-.353.353.353.354c.006.005.041.05.041.17a.9.9 0 0 1-.121.416c-.165.288-.503.56-1.066.56z"></path>
                            </svg>
                          </button>
                          ${post.dislikes}
                          <button type="button" id="post-dislike-button" class="btn btn-outline-secondary" data-post-id="${post.id}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-hand-thumbs-down" viewBox="0 0 16 16">
                              <path d="M8.864 15.674c-.956.24-1.843-.484-1.908-1.42-.072-1.05-.23-2.015-.428-2.59-.125-.36-.479-1.012-1.04-1.638-.557-.624-1.282-1.179-2.131-1.41C2.685 8.432 2 7.85 2 7V3c0-.845.682-1.464 1.448-1.546 1.07-.113 1.564-.415 2.068-.723l.048-.029c.272-.166.578-.349.97-.484C6.931.08 7.395 0 8 0h3.5c.937 0 1.599.478 1.934 1.064.164.287.254.607.254.913 0 .152-.023.312-.077.464.201.262.38.577.488.9.11.33.172.762.004 1.15.069.13.12.268.159.403.077.27.113.567.113.856s-.036.586-.113.856c-.035.12-.08.244-.138.363.394.571.418 1.2.234 1.733-.206.592-.682 1.1-1.2 1.272-.847.283-1.803.276-2.516.211a10 10 0 0 1-.443-.05 9.36 9.36 0 0 1-.062 4.51c-.138.508-.55.848-1.012.964zM11.5 1H8c-.51 0-.863.068-1.14.163-.281.097-.506.229-.776.393l-.04.025c-.555.338-1.198.73-2.49.868-.333.035-.554.29-.554.55V7c0 .255.226.543.62.65 1.095.3 1.977.997 2.614 1.709.635.71 1.064 1.475 1.238 1.977.243.7.407 1.768.482 2.85.025.362.36.595.667.518l.262-.065c.16-.04.258-.144.288-.255a8.34 8.34 0 0 0-.145-4.726.5.5 0 0 1 .595-.643h.003l.014.004.058.013a9 9 0 0 0 1.036.157c.663.06 1.457.054 2.11-.163.175-.059.45-.301.57-.651.107-.308.087-.67-.266-1.021L12.793 7l.353-.354c.043-.042.105-.14.154-.315.048-.167.075-.37.075-.581s-.027-.414-.075-.581c-.05-.174-.111-.273-.154-.315l-.353-.354.353-.354c.047-.047.109-.176.005-.488a2.2 2.2 0 0 0-.505-.804l-.353-.354.353-.354c.006-.005.041-.05.041-.17a.9.9 0 0 0-.121-.415C12.4 1.272 12.063 1 11.5 1"></path>
                            </svg>
                          </button>
                        </div>
                      </div>

                      ${commentsHTML}
                      
                      <div class="card my-4 bg-dark text-white bg-gradient">
                        <div class="card-body">
                          <h5 class="card-title fst-italic mb-3">Оставить комментарий</h5>
                          <form action="" method="post">
                            <div class="mb-3">
                              <label for="commentInput" class="form-label">Ваш комментарий</label>
                              <input type="hidden" name="post_id" value="${post.id}">
                              <textarea name="comment_text" class="form-control bg-dark text-white border-secondary" id="commentInput" rows="1" placeholder="Введите ваш комментарий здесь..."></textarea>
                            </div>
                            <button name="comment-submit" type="submit" class="btn btn-outline-light" id="comment-submit">Отправить</button>
                          </form>
                        </div>
                      </div>
                  `;
                  postsContainer.appendChild(postElement);
              };

              // Обновляем offset для следующего запроса
              offset += limit;

              // Переназначаем IntersectionObserver для нового последнего поста
              setupIntersectionObserver();

          } catch (error) {
              console.error('Ошибка при загрузке постов:', error);
              loadingIndicator.textContent = 'Ошибка загрузки постов.';
          } finally {
              isLoading = false;
              // Если еще не достигли конца, скрываем индикатор загрузки,
              // чтобы он снова появился при скролле к новому концу.
              if (!isLastPage) {
                  loadingIndicator.style.display = 'none';
              }
          }
      }

      /**
       * Настраивает IntersectionObserver для отслеживания последнего загруженного поста.
       */
      function setupIntersectionObserver() {
          // Удаляем предыдущего наблюдателя, если он был (для избежания утечек или дублирования)
          // В данном случае, мы просто перезапускаем его, так как у нас один контейнер
          // и мы всегда наблюдаем за последним элементом.

          const posts = postsContainer.querySelectorAll('.post');
          if (posts.length === 0) return; // Нет постов для наблюдения

          const lastPost = posts[posts.length - 1];

          // Создаем новый IntersectionObserver
          const observer = new IntersectionObserver(entries => {
              entries.forEach(entry => {
                  // Если последний пост видим
                  if (entry.isIntersecting) {
                      loadPosts(); // Загружаем следующие посты
                      observer.unobserve(lastPost); // Прекращаем наблюдение за этим постом, чтобы не загружать повторно
                  }
              });
          }, {
              root: null, // Использует вьюпорт как корень
              rootMargin: '0px', // Нет смещения
              threshold: 0.1 // Когда 10% поста видно
          });

          // Начинаем наблюдение за последним постом
          observer.observe(lastPost);
      }
      postsContainer.addEventListener('click', function(event) {
          const likeButton = event.target.closest('#post-like-button');
          const dislikeButton = event.target.closest('#post-dislike-button');
          if (likeButton) { // Если такой элемент найден (даже если кликнули по его содержимому)
              const postId = likeButton.getAttribute('data-post-id');
              if (postId) {
                  console.log('Нажата кнопка лайка для поста ID:', postId);
                  handleLike(postId);
              } else {
                  console.warn('Найденная кнопка лайка без data-post-id!');
              }
          }
          if (dislikeButton) { // Если такой элемент найден (даже если кликнули по его содержимому)
              const postId = dislikeButton.getAttribute('data-post-id');
              if (postId) {
                  console.log('Нажата кнопка дизлайка для поста ID:', postId);
                  handleDislike(postId);
              } else {
                  console.warn('Найденная кнопка дизлайка без data-post-id!');
              }
          }
      });
      // Инициализация: загружаем первые 10 постов при загрузке страницы
      loadPosts();

  </script>

  <!--  Footer  -->
  <?php
  include 'src/views/partials/footer.html';
  ?>
  </body>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" integrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz" crossorigin="anonymous"></script>
  <script>
    const passwordInput = document.getElementById('reg-password');
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const passwordMatchError = document.getElementById('password-match-error');
    const registrationSubmit = document.getElementById('reg-submit');
    const loginHeader = document.getElementById('login-header');
    const logoutHeader = document.getElementById('logout-header');

    function checkPasswordMatch() {
      if (passwordInput.value !== confirmPasswordInput.value) {
        registrationSubmit.style.display = 'none';
        passwordMatchError.style.display = 'block';
        confirmPasswordInput.setCustomValidity('Пароли не совпадают!');
        return false;
      } else {
        registrationSubmit.style.display = 'block';
        passwordMatchError.style.display = 'none';
        confirmPasswordInput.setCustomValidity('');
        return true;
      }
    }

    function showLogoutHeader(){
      loginHeader.style.display = 'none';
      logoutHeader.style.display = 'block';
    }

    function showLoginHeader(){
      loginHeader.style.display = 'block';
      logoutHeader.style.display = 'none';
    }

    function initializeHeader() {
        const body = document.body;
        const isLoggedIn = body.getAttribute('data-user-logged-in') === 'false';

        if (isLoggedIn) {
            showLogoutHeader();
        } else {
            showLoginHeader();
        }
    }
    document.addEventListener('DOMContentLoaded', initializeHeader);

    confirmPasswordInput.addEventListener('input', checkPasswordMatch);
    passwordInput.addEventListener('input', checkPasswordMatch); // Также проверять, если первый пароль меняется
  </script>
</html>