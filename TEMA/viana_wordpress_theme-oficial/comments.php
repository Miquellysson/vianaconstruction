
<?php
/**
 * Template para comentários
 * Viana Designer Construction Theme
 */

if (post_password_required()) {
    return;
}
?>

<div id="comments" class="comments-area" style="margin-top: 40px; max-width: 800px;">
    <?php if (have_comments()) : ?>
        <h3 class="comments-title" style="color: var(--primary-color); margin-bottom: 30px;">
            <?php
            $comments_number = get_comments_number();
            if ($comments_number === 1) {
                echo '1 Comment';
            } else {
                echo $comments_number . ' Comments';
            }
            ?>
        </h3>

        <ol class="comment-list" style="list-style: none; padding: 0;">
            <?php
            wp_list_comments(array(
                'style' => 'ol',
                'short_ping' => true,
                'callback' => 'viana_custom_comment',
            ));
            ?>
        </ol>

        <?php if (get_comment_pages_count() > 1 && get_option('page_comments')) : ?>
            <nav class="comment-navigation" style="margin-top: 30px;">
                <div class="nav-previous"><?php previous_comments_link('← Older Comments'); ?></div>
                <div class="nav-next"><?php next_comments_link('Newer Comments →'); ?></div>
            </nav>
        <?php endif; ?>

    <?php endif; ?>

    <?php if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) : ?>
        <p class="no-comments" style="color: #666; font-style: italic;">Comments are closed.</p>
    <?php endif; ?>

    <?php
    comment_form(array(
        'title_reply' => 'Leave a Comment',
        'title_reply_to' => 'Leave a Reply to %s',
        'cancel_reply_link' => 'Cancel Reply',
        'label_submit' => 'Post Comment',
        'class_submit' => 'btn',
        'comment_field' => '<p class="comment-form-comment"><label for="comment">Comment *</label><textarea id="comment" name="comment" cols="45" rows="8" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px;"></textarea></p>',
        'fields' => array(
            'author' => '<p class="comment-form-author"><label for="author">Name *</label><input id="author" name="author" type="text" value="" size="30" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px;" /></p>',
            'email' => '<p class="comment-form-email"><label for="email">Email *</label><input id="email" name="email" type="email" value="" size="30" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px;" /></p>',
            'url' => '<p class="comment-form-url"><label for="url">Website</label><input id="url" name="url" type="url" value="" size="30" style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px;" /></p>',
        ),
    ));
    ?>
</div>

<?php
// Custom comment callback function
function viana_custom_comment($comment, $args, $depth) {
    $GLOBALS['comment'] = $comment;
    ?>
    <li id="comment-<?php comment_ID(); ?>" <?php comment_class('comment'); ?> style="background: var(--light-gray); margin-bottom: 20px; padding: 20px; border-radius: 8px;">
        <div class="comment-meta" style="margin-bottom: 15px;">
            <div class="comment-author" style="font-weight: bold; color: var(--primary-color);">
                <?php echo get_comment_author(); ?>
            </div>
            <div class="comment-date" style="color: #666; font-size: 0.9rem;">
                <a href="<?php echo esc_url(get_comment_link($comment->comment_ID)); ?>" style="color: #666;">
                    <?php echo get_comment_date() . ' at ' . get_comment_time(); ?>
                </a>
            </div>
        </div>
        
        <div class="comment-content" style="margin-bottom: 15px;">
            <?php if ($comment->comment_approved == '0') : ?>
                <p style="color: #666; font-style: italic;">Your comment is awaiting moderation.</p>
            <?php endif; ?>
            <?php comment_text(); ?>
        </div>
        
        <div class="comment-reply">
            <?php comment_reply_link(array_merge($args, array(
                'depth' => $depth,
                'max_depth' => $args['max_depth'],
                'reply_text' => 'Reply',
                'login_text' => 'Log in to Reply'
            ))); ?>
        </div>
    </li>
    <?php
}
?>

