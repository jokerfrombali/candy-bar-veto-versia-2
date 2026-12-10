<?php
defined('ABSPATH') || exit;
get_header();
cb_breadcrumbs([['name' => 'Главная', 'url' => '/'], ['name' => is_404() ? 'Страница не найдена' : wp_get_document_title()]]);
?>
<div class="wrap narrow">
<?php if (is_404()) : ?>
  <div class="page-head"><h1>Страница не найдена</h1></div>
  <div class="prose"><p>Такой страницы нет — возможно, она переехала. Попробуйте поиск или перейдите в <a href="/catalog/">каталог десертов</a>.</p></div>
  <?php cb_cat_tiles(null, 'tiles-catalog'); ?>
<?php else : ?>
  <div class="page-head"><h1><?= esc_html(wp_get_document_title()) ?></h1></div>
  <div class="prose"><?php while (have_posts()) : the_post(); ?><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); endwhile; ?></div>
<?php endif; ?>
</div>
<?php get_footer();
