<?php
// Dashboard class
class Amelia_Clone_Dashboard {
    public function __construct() {
        add_action('admin_menu', [$this, 'register_dashboard_page']);
    }

    public function register_dashboard_page() {
        add_menu_page(
            'Amelia Clone Dashboard',
            'Dashboard',
            'manage_options',
            'amelia-clone-dashboard',
            [$this, 'render_dashboard'],
            'dashicons-chart-line',
            2
        );
    }

    public function render_dashboard() {
        echo '<div class="wrap">';
        echo '<h1 style="font-size: 24px; font-weight: bold;">Hello admin1 👋</h1>';
        echo '<p style="font-size: 16px;">You have <span style="color:green; font-weight: bold;">✔️ 0 approved appointments</span> and <span style="color:red; font-weight: bold;">⏰ 0 pending appointments</span> for today.</p>';
        echo '<div style="display: flex; gap: 20px; margin-top: 20px;">';
        echo '<div style="flex: 1; border: 1px solid #ddd; border-radius: 8px; padding: 20px; text-align: center;">';
        echo '<h2 style="font-size: 18px; font-weight: bold;">Approved Appointments</h2>';
        echo '<p style="font-size: 24px; font-weight: bold;">0</p>';
        echo '<button style="background-color: #0073aa; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;">View Appointments</button>';
        echo '</div>';
        echo '<div style="flex: 1; border: 1px solid #ddd; border-radius: 8px; padding: 20px; text-align: center;">';
        echo '<h2 style="font-size: 18px; font-weight: bold;">Percentage of Load</h2>';
        echo '<p style="font-size: 24px; font-weight: bold;">0%</p>';
        echo '</div>';
        echo '<div style="flex: 1; border: 1px solid #ddd; border-radius: 8px; padding: 20px; text-align: center;">';
        echo '<h2 style="font-size: 18px; font-weight: bold;">Revenue</h2>';
        echo '<p style="font-size: 24px; font-weight: bold;">$0.00</p>';
        echo '<button style="background-color: #0073aa; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer;">View Finance</button>';
        echo '</div>';
        echo '</div>';

        // Tabbed interface
        echo '<div style="margin-top: 40px;">';
        echo '<ul style="display: flex; list-style: none; padding: 0; margin: 0; border-bottom: 1px solid #ddd;">';
        echo '<li style="margin-right: 20px; padding: 10px; cursor: pointer; border-bottom: 2px solid #0073aa; font-weight: bold;">Employees</li>';
        echo '<li style="margin-right: 20px; padding: 10px; cursor: pointer;">Services</li>';
        echo '</ul>';

        // Employees table
        echo '<table style="width: 100%; border-collapse: collapse; margin-top: 20px;">';
        echo '<thead style="background-color: #f9f9f9;">';
        echo '<tr>';
        echo '<th style="border: 1px solid #ddd; padding: 10px;">Employee</th>';
        echo '<th style="border: 1px solid #ddd; padding: 10px;"># of appointments</th>';
        echo '<th style="border: 1px solid #ddd; padding: 10px;">Sum of payments</th>';
        echo '<th style="border: 1px solid #ddd; padding: 10px;"># of Hours in appointment</th>';
        echo '<th style="border: 1px solid #ddd; padding: 10px;">% of load</th>';
        echo '</tr>';
        echo '</thead>';
        echo '<tbody>'; // Placeholder for data
        echo '<tr>'; 
        echo '<td style="border: 1px solid #ddd; padding: 10px; text-align: center;" colspan="5">No Data</td>';
        echo '</tr>';
        echo '</tbody>';
        echo '</table>';
        echo '</div>';

        // Upcoming appointments section
        echo '<div style="margin-top: 40px;">';
        echo '<h2 style="font-size: 18px; font-weight: bold;">Upcoming appointments</h2>';
        echo '<div style="border: 1px solid #ddd; border-radius: 8px; padding: 20px; text-align: center;">';
        echo '<p style="font-size: 16px; color: #888;">You don\'t have any upcoming appointments yet</p>';
        echo '</div>';
        echo '</div>';

        // Interests / Conversions section
        echo '<div style="margin-top: 40px;">';
        echo '<h2 style="font-size: 18px; font-weight: bold;">Interests / Conversions</h2>';
        echo '<div style="display: flex; gap: 20px;">';

        // Employees / Services dropdown
        echo '<div style="flex: 2; border: 1px solid #ddd; border-radius: 8px; padding: 20px;">';
        echo '<h3 style="font-size: 16px; font-weight: bold;">Employees</h3>';
        echo '<select style="width: 100%; padding: 10px; margin-bottom: 20px;">';
        echo '<option>Select</option>';
        echo '</select>';
        echo '<div style="height: 200px; border: 1px solid #ddd; margin-top: 20px;">';
        echo '<p style="text-align: center; color: #888;">Views and Appointments chart placeholder</p>';
        echo '</div>';
        echo '</div>';

        // Customers section
        echo '<div style="flex: 1; border: 1px solid #ddd; border-radius: 8px; padding: 20px; text-align: center;">';
        echo '<h3 style="font-size: 16px; font-weight: bold;">Customers</h3>';
        echo '<div style="height: 200px; border: 1px solid #ddd; margin-top: 20px;">';
        echo '<p style="text-align: center; color: #888;">Customer chart placeholder</p>';
        echo '</div>';
        echo '<p style="margin-top: 20px;">0 New</p>';
        echo '<p>0 Returning</p>';
        echo '</div>';

        echo '</div>';
        echo '</div>';

        echo '</div>';
    }
}
