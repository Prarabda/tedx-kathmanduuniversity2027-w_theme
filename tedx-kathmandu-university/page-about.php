<?php
/**
 * Template Name: About TEDxKU
 *
 * @package tedxku
 */
if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<section class="page-hero">
    <div class="section-label">About Us</div>
    <h1>Ideas Worth <span>Spreading.</span></h1>
    <p>TEDxKathmandu University is an independently organized TED event bringing together curious minds, bold thinkers, and storytellers in Dhulikhel, Nepal.</p>
</section>

<section class="section-pad section-dark">
    <div class="two-col">
        <div class="info-card">
            <div class="section-label">What is TEDx?</div>
            <h3>Local Spirit, Global Stage</h3>
            <p>In the spirit of ideas worth spreading, TED has created a program called TEDx. TEDx is a program of local, self-organized events that bring people together to share a TED-like experience.</p>
            <p>At our TEDxKathmandu University event, TED Talks video and live speakers combine to spark deep discussion and connection in a small group.</p>
        </div>

        <div class="info-card">
            <div class="section-label">2027 Theme</div>
            <h3>Perceiving Perspectives.</h3>
            <p>Every individual experiences the world differently. Our backgrounds, beliefs, cultures, and experiences influence the way we interpret the things around us.</p>
            <p>Perceiving Perspectives invites us to challenge our assumptions, explore unfamiliar viewpoints, and look beyond what we already know.</p>
        </div>
    </div>

    <?php while (have_posts()) : the_post(); ?>
        <?php if (get_the_content()) : ?>
            <div class="single-speaker-body" style="margin-top:56px;">
                <?php the_content(); ?>
            </div>
        <?php endif; ?>
    <?php endwhile; ?>
</section>

<?php get_footer(); ?>
