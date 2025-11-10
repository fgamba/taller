<?php 

 /**
     * Plugin Name: Taller Custom Plugin
     * Plugin URI:  https://example.com/taller-custom-plugin
     * Description: A brief description of what your plugin does.
     * Version:     1.0.0
     * Author:      Fernando Gamba
     * Author URI:  https://example.com/your-website
     * License:     GPL-2.0+
     * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
     * Text Domain: taller-custom-plugin
     * Domain Path: /languages
     */
	 
	 
define('TALLER_GLOBAL', 'taller_global');
	 
function get_users() {
	$filePath = 'https://jsonplaceholder.typicode.com/users';
	$json = file_get_contents($filePath);
	try {
		$users = json_decode($json, true);
		$html = '<table><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>City</th></tr></thead><tbody>';
		foreach ($users as $user) {
			$html .= '<tr><td>'. $user->id.'</td><td>'. $user->name .'</td><td>'. $user->email .'</td><td>'. $user->address['city'] .'</td></tr>';
		}
		$html .= '</tbody></table>';
	} catch(Exception e) {
		error_log(e->getMessage());
	}
}


add_shortcode('json_users', 'get_users');