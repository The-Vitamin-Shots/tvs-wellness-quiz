<?php
/**
 * Plugin Name: TVS Wellness Quiz
 * Plugin URI: https://thevitaminshots.com/quiz/
 * Description: Beautiful SEO-optimized wellness quiz. Use [tvs_quiz_page] for the full page or [tvs_quiz] for quiz only.
 * Version: 2.0.0
 * Author: The Vitamin Shots
 * Author URI: https://thevitaminshots.com
 * License: GPL v2 or later
 */
if (!defined('ABSPATH')) exit;

class TVS_Wellness_Quiz {
    public function __construct() {
        add_shortcode('tvs_quiz', array($this, 'render_quiz'));
        add_shortcode('tvs_quiz_page', array($this, 'render_page'));
        add_action('wp_head', array($this, 'schema'));
    }
    public function schema() {
        if (!is_page('quiz')) return;
        echo '<script type="application/ld+json">{"@context":"https://schema.org","@type":"Quiz","name":"Find Your Perfect Vitamin Match","description":"Take our free 60-second wellness quiz to discover your perfect vitamin supplement.","numberOfQuestions":7,"timeRequired":"PT1M","provider":{"@type":"Organization","name":"The Vitamin Shots","url":"https://thevitaminshots.com"}}</script>';
        echo "\n";
        echo '<script type="application/ld+json">{"@context":"https://schema.org","@type":"FAQPage","mainEntity":[{"@type":"Question","name":"What vitamin supplement is best for energy and brain function?","acceptedAnswer":{"@type":"Answer","text":"Vitamin Shots are banana-flavored ready-to-drink liquid supplements with B-vitamins, antioxidants, and minerals. Liquid form allows up to 98% nutrient absorption."}},{"@type":"Question","name":"What is the best supplement for hair, skin, and nails?","acceptedAnswer":{"@type":"Answer","text":"Glam Dust is a coconut-flavored beauty powder with collagen-supporting nutrients, biotin, and amino acids for radiant skin, luscious hair, and pristine nails."}},{"@type":"Question","name":"What is the best vegan vitamin powder?","acceptedAnswer":{"@type":"Answer","text":"Vitamin Sprinkles is a vanilla-flavored powder you mix into food or drinks. 100% vegan, non-GMO, gluten-free."}},{"@type":"Question","name":"Are The Vitamin Shots products vegan?","acceptedAnswer":{"@type":"Answer","text":"Yes! All products are 100% vegan, non-GMO, gluten-free, sugar-free, alcohol-free with no artificial sweeteners."}},{"@type":"Question","name":"Do you offer a money-back guarantee?","acceptedAnswer":{"@type":"Answer","text":"All products come with a 30-day money-back guarantee."}},{"@type":"Question","name":"Why are liquid vitamins better than pills?","acceptedAnswer":{"@type":"Answer","text":"Your body absorbs up to 98% of nutrients in liquid form versus just 10-20% from pills."}}]}</script>';
        echo "\n";
        echo '<script type="application/ld+json">{"@context":"https://schema.org","@type":"BreadcrumbList","itemListElement":[{"@type":"ListItem","position":1,"name":"Home","item":"https://thevitaminshots.com/"},{"@type":"ListItem","position":2,"name":"Wellness Quiz","item":"https://thevitaminshots.com/quiz/"}]}</script>';
    }
    public function render_page() {
        ob_start();
        // Read and output the HTML template (everything inside <body>)
        $file = plugin_dir_path(__FILE__) . 'quiz-template.html';
        if (file_exists($file)) {
            echo file_get_contents($file);
        }
        return ob_get_clean();
    }
    public function render_quiz() {
        ob_start();
        $file = plugin_dir_path(__FILE__) . 'quiz-only.html';
        if (file_exists($file)) {
            echo file_get_contents($file);
        }
        return ob_get_clean();
    }
}
new TVS_Wellness_Quiz();
