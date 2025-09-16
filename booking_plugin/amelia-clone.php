<?php
/**
 * Plugin Name: Amelia Clone
 * Description: A custom Amelia-style dashboard plugin (appointments, staff, customers, finance).
 * Version: 1.0.0
 * Author: Your Name
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// 🔹 Include class files (agar banaye hue hain)
require_once plugin_dir_path( __FILE__ ) . 'includes/class-dashboard.php';

// Instantiate the dashboard class
new Amelia_Clone_Dashboard();

// 🔹 Hook to add admin menu
add_action( 'admin_menu', 'amelia_clone_register_admin_menu' );

function amelia_clone_register_admin_menu() {
    // Main Dashboard Page
    // add_menu_page(
    //     'Dashboard',     // Page title
    //     'Dashboard',     // Menu title
    //     'manage_options',             // Capability
    //     'amelia-clone-dashboard',     // Menu slug
    //     'amelia_clone_dashboard_page',// Callback
    //     'dashicons-calendar-alt',     // Icon
    //     3                             // Position
    // );

    // Sub Pages
    add_submenu_page(
        'amelia-clone-dashboard',
        'Appointments',
        'Appointments',
        'manage_options',
        'amelia-clone-appointments',
        'amelia_clone_appointments_page'
    );

    add_submenu_page(
        'amelia-clone-dashboard',
        'Employees',
        'Employees',
        'manage_options',
        'amelia-clone-employees',
        'amelia_clone_employees_page'
    );

    add_submenu_page(
        'amelia-clone-dashboard',
        'Customers',
        'Customers',
        'manage_options',
        'amelia-clone-customers',
        'amelia_clone_customers_page'
    );

    add_submenu_page(
        'amelia-clone-dashboard',
        'Finance',
        'Finance',
        'manage_options',
        'amelia-clone-finance',
        'amelia_clone_finance_page'
    );

    add_submenu_page(
        'amelia-clone-dashboard',
        'Settings',
        'Settings',
        'manage_options',
        'amelia-clone-settings',
        'amelia_clone_settings_page'
    );
}

// 🔹 Dashboard Page Callback
function amelia_clone_dashboard_page() {
    echo "<div class='wrap'><h1>Amelia Clone Dashboard</h1><p>Here you will see widgets: Approved Appointments, Revenue, Staff Stats, etc.</p></div>";
}

// 🔹 Sub Pages Callbacks
function amelia_clone_appointments_page() {
    echo "<div class='wrap'><h1>Appointments</h1><p>Appointments list will go here.</p></div>";
}

function amelia_clone_employees_page() {
    echo "<div class='wrap'><h1>Employees</h1><p>Employees management will go here.</p></div>";
}

function amelia_clone_customers_page() {
    echo "<div class='wrap'><h1>Customers</h1><p>Customers overview will go here.</p></div>";
}

function amelia_clone_finance_page() {
    echo "<div class='wrap'><h1>Finance</h1><p>Financial reports and graphs will go here.</p></div>";
}

function amelia_clone_settings_page() {
    echo "<div class='wrap'><h1>Settings</h1><p>Plugin settings will go here.</p></div>";
}
