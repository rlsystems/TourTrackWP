<?php
//Get the post ID
$post_id = get_the_ID();

//Get only the approved comments
$args = array(
    'status' => 'approve',
    'post_id' => $post_id 

);
 
// The comment Query
$comments_query = new WP_Comment_Query;
$comments = $comments_query->query( $args );



comment_form(
    array(
        'title_reply_before' => '<h2 id="reply-title" class="comment-reply-title">',
        'title_reply_after'  => '</h2>',
    )
);

 
if ( have_comments() ) : ?>
    <h2 class="comments-title">
        <?php
            $comments_number = get_comments_number();
        if ( '1' === $comments_number ) {
            /* translators: %s: Post title. */
            printf( _x( 'Comments on &ldquo;%s&rdquo;', 'comments title', 'twentysixteen' ), get_the_title() );
        } else {
            printf(
                /* translators: 1: Number of comments, 2: Post title. */
                _nx(
                    '%1$s comment on &ldquo;%2$s&rdquo;',
                    '%1$s comments on &ldquo;%2$s&rdquo;',
                    $comments_number,
                    'comments title',
                    'twentysixteen'
                ),
                number_format_i18n( $comments_number ),
                get_the_title()
            );
        }
        ?>
    </h2>

    <?php the_comments_navigation(); ?>

    <ol class="comment-list">
        <?php
            wp_list_comments(
                array(
                    'style'       => 'ol',
                    'short_ping'  => true,
                    'avatar_size' => 42,
                )
            );
        ?>
    </ol><!-- .comment-list -->

    <?php the_comments_navigation(); ?>

<?php endif; // Check for have_comments(). ?>

<?php
    // If comments are closed and there are comments, let's leave a little note, shall we?
if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
    ?>
<p class="no-comments"><?php _e( 'Comments are closed.', 'twentysixteen' ); ?></p>
<?php endif; ?>