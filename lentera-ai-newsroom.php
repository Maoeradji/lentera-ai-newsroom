<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://lentera.co.id
 * @since             1.0.0
 * @package           Lentera_Ai_Newsroom
 *
 * @wordpress-plugin
 * Plugin Name:       LENTERA AI Newsroom
 * Plugin URI:        https://lentera.ai.newsroom.co.id
 * Description:       LENTERA AI Newsroom adalah plugin AI WordPress yang dirancang khusus untuk kebutuhan redaksi media digital. Plugin ini membantu proses jurnalistik mulai dari pencarian ide berita, riset, penulisan artikel, penyuntingan, pemeriksaan fakta, optimasi SEO, hingga publikasi dan distribusi konten ke berbagai platform.

Dilengkapi dengan sistem AI Agent yang saling terintegrasi, LENTERA AI Newsroom menghadirkan berbagai modul seperti AI Reporter, AI Writer, AI Editor, AI Fact Checker, AI SEO, AI Translator, AI Creative, AI Social Media, dan AI Analytics untuk meningkatkan produktivitas redaksi tanpa menghilangkan peran editor dalam pengambilan keputusan akhir.

Plugin ini dibangun untuk mendukung media modern yang mengutamakan kecepatan, akurasi, kualitas, dan integritas jurnalistik. Dengan arsitektur yang fleksibel dan mudah dikembangkan, LENTERA AI Newsroom dapat menjadi pusat kendali newsroom digital, membantu organisasi media menghasilkan konten berkualitas secara lebih efisien, aman, dan sesuai standar editorial.

Tagline: One Platform. Intelligent Newsroom. Trusted Journalism.
 * Version:           1.0.0
 * Author:            Ilham Maoeradji
 * Author URI:        https://lentera.co.id/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       lentera-ai-newsroom
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'LENTERA_AI_NEWSROOM_VERSION', '1.0.0' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-lentera-ai-newsroom-activator.php
 */
function activate_lentera_ai_newsroom() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-lentera-ai-newsroom-activator.php';
	Lentera_Ai_Newsroom_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-lentera-ai-newsroom-deactivator.php
 */
function deactivate_lentera_ai_newsroom() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-lentera-ai-newsroom-deactivator.php';
	Lentera_Ai_Newsroom_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_lentera_ai_newsroom' );
register_deactivation_hook( __FILE__, 'deactivate_lentera_ai_newsroom' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-lentera-ai-newsroom.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_lentera_ai_newsroom() {

	$plugin = new Lentera_Ai_Newsroom();
	$plugin->run();

}
run_lentera_ai_newsroom();
