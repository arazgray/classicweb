<?php
if ( post_password_required() ) {
    return;
}
?>
<div id="comments" class="content-comments">
    <?php if ( have_comments() ) : ?>
        <ol class="comment-list">
            <?php wp_list_comments( array( 'avatar_size' => 0, 'callback' => 'classicweb_comment' ) ); ?>
        </ol>
        <?php the_comments_pagination(); ?>
    <?php endif; ?>
    <?php comment_form( array(
        'class_form' => 'comment-form',
        'title_reply' => '',
        'id_submit' => 'submit',
        'class_submit' => 'button',
        'comment_notes_before' => '',
        'comment_notes_after' => '',
        'submit_field' => '<p class="form-submit">%1$s %2$s</p>',
        'comment_field' => '<span id="comment-left"><textarea id="comment" name="comment" placeholder="' . esc_attr__( 'Your comment', 'classicweb' ) . '" aria-label="' . esc_attr__( 'Your comment', 'classicweb' ) . '" required dir="auto"></textarea></span>',
    ) ); ?>
</div>
