<?php
function api_user_likes_get($request) {
  $user = wp_get_current_user();
  $user_id = (int) $user->ID;

  if ($user_id === 0) {
    return new WP_Error('error', 'Usuário não possui permissão.', ['status' => 401]);
  }

  $args = [
    'post_type' => 'post',
    'posts_per_page' => -1,
    'meta_query' => [
      [
        'key' => 'user_likes',
        'value' => $user_id,
        'compare' => 'LIKE',
      ],
    ],
  ];

  $query = new WP_Query($args);
  $posts = $query->posts;

  $photos = [];
  if ($posts) {
    foreach ($posts as $post) {
      $photos[] = photo_data($post);
    }
  }

  return rest_ensure_response($photos);
}

function register_api_user_likes_get() {
  register_rest_route('api', '/user-likes', [
    'methods' => WP_REST_Server::READABLE,
    'callback' => 'api_user_likes_get',
  ]);
}
add_action('rest_api_init', 'register_api_user_likes_get');
?>