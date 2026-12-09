<?php
get_header();

while ( have_posts() ) : the_post(); ?>

<main class="page-container">

        <section class="row container banner-block flex justify-center items-center theme--image">
            <div class="block-bg-img">
                <?php block_media( get_field('room_media'), [
                    'img_sizes' => array('default' => 'img_1367', 'page_area' => 100, 'mobile_page_area' => 100),
                    'dynamic_mobile' => false,
                    'video_autoplay' => true,
                    'allow_aspect' => false 
                ]); ?>
            </div>
            <div class="banner-content-block">
                <?php if( get_field('rooms_page', 'options') ): ?>
                    <a class="button icon-left back no-margin-right minor mb-3" href="<?php echo get_the_permalink( get_field('rooms_page', 'options') ); ?>">
                        <svg width="27" height="27" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 48 48"><title>caret-left</title><g class="caret-left"><polyline class="arrowhead" points="29.018 36.036 16.982 24 29.018 11.964" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"/></g></svg>
                        Back to Rooms & Suites
                    </a>
                <?php endif; ?>
                <?php if( get_field('overline') ): ?>
                    <p class="mb-2 overline color-accent">
                        <?php the_field('overline'); ?>
                    </p>
                <?php endif; ?>
                <h1 class="mb-12">
                    <?php if( get_field('title') ): ?>
                            <?php the_field('title'); ?>
                    <?php else: ?>
                        <?php the_title(); ?>
                    <?php endif; ?>
                    <?php if( get_field('price_tag') ): ?>
                        <span class="subtitle">
                            <?php the_field('price_tag'); ?>
                        </span>
                    <?php endif; ?>
                </h1>
                <?php if( get_field('link_field') ): ?>
                    <div class="buttons centered no-margin">
                        <?php block_buttons(get_field('link_field'), [
                            'class' => 'button theme--image',
                            'type'  => 'primary'
                        ]); ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="container single-room-content">
            <?php if( get_field('content') ): ?>
                <div class="modal-content-block modal-content-block--line size-m mb-12">
                    <p><?php the_field('content', false, false); ?></p>
                </div>
            <?php endif; ?>
            <?php if( have_rows('features') ): ?>
                <div class="modal-content-block mb-8">
                <?php while ( have_rows('features') ) : the_row(); ?>
                    <?php if(get_sub_field('title')): ?>
                        <p class="feature-title size-m mt-4"><?php the_sub_field('title'); ?></p>
                    <?php endif; ?>
                    <div class="featured-list-full flex flex-col mb-0">
                        <?php while ( have_rows('list_features') ) : the_row(); ?>
                            <div class="list-content">
                                <?php if( get_sub_field('feature') ): ?><div class="size-m mb-2"><?php the_sub_field('feature'); ?></div><?php endif; ?>
                            </div>
                        <?php endwhile; ?>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
            <?php if(get_field('additional_booking_information')): ?>
                <div class="modal-content-block mb-4">
                    <?php the_field('additional_booking_information', false, false); ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
<?php 
endwhile;

get_footer();