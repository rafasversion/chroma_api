<?php
function api_like_post($request) {
    $user = wp_get_current_user();
    $user_id = (int) $user->ID;

    if ($user_id === 0) {
        return new WP_Error('error', 'Usuário não possui permissão.', ['status' => 401]);
    }

    $post_id = $request['id'];
    $post = get_post($post_id);

    if (!$post) {
        return new WP_Error('error', 'Post não encontrado.', ['status' => 404]);
    }

    $likes = get_post_meta($post_id, 'user_likes', true);
    if (!is_array($likes)) {
        $likes = [];
    }

    if (in_array($user_id, $likes)) {
        $likes = array_diff($likes, [$user_id]);
        $message = 'Like removido.';
    } else {
        $likes[] = $user_id;
        $message = 'Like adicionado.';
    }

    update_post_meta($post_id, 'user_likes', array_values($likes));

    $response = [
        'message' => $message,
        'count' => count($likes),
        'user_id' => $user_id
    ];

    return rest_ensure_response($response);
}

function register_api_like_post() {
    register_rest_route('api', '/like/(?P<id>[0-9]+)', [
        'methods' => WP_REST_Server::CREATABLE,
        'callback' => 'api_like_post',
    ]);
}
add_action('rest_api_init', 'register_api_like_post');
?>