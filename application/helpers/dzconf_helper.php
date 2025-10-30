<?php

function getConfDz()
{
    return array(

        'name' => 'Admin',

        'public' => array(
            'favicon' => 'media/img/logo/favicon.ico',
            'fonts' => array(
                'google' => array(
                    'families' => array(
                        'Poppins:300,400,500,600,700',
                    ),
                ),
            ),
            'global' => array(
                'css' => array(
                    'css/style.css',
                    'vendor/sweetalert2/dist/sweetalert2.min.css',
                    'vendor/bootstrap-select/dist/css/bootstrap-select.min.css',
                    'vendor/toastr/css/toastr.min.css',
                    'css/custom.css',
                ),
                'js' => array(
                    'top' => array(
                        'vendor/global/global.min.js',
                        'vendor/bootstrap-select/dist/js/bootstrap-select.min.js',
                    ),
                    'bottom' => array(
                        'vendor/sweetalert2/dist/sweetalert2.min.js',
                        'js/custom.js',
                        'js/deznav-init.js',
                        'vendor/moment/moment.min.js',
                        'vendor/toastr/js/toastr.min.js',
                        'js/plugins-init/toastr-init.js',
                        'vendor/hotkeys-js/dist/hotkeys.min.js',

                    ),
                ),
            ),
            'pagelevel' => array(
                'css' => array(
                    'ZenixadminController_dashboard_1' => array(
                        'vendor/chartist/css/chartist.min.css',
                        'vendor/owl-carousel/owl.carousel.css',
                    ),
                    'ZenixadminController_dashboard_2' => array(
                        'vendor/chartist/css/chartist.min.css',
                        'vendor/owl-carousel/owl.carousel.css',
                    ),
                    'ZenixadminController_coin_details' => array(
                        'vendor/chartist/css/chartist.min.css',
                        'vendor/bootstrap-daterangepicker/daterangepicker.css',
                    ),
                    'ZenixadminController_portofolio' => array(
                        'vendor/chartist/css/chartist.min.css',
                    ),
                    'ZenixadminController_market_capital' => array(
                        'vendor/chartist/css/chartist.min.css',
                        'vendor/datatables/css/jquery.dataTables.min.css',
                    ),
                    'ZenixadminController_tranasactions' => array(
                        'vendor/datatables/css/jquery.dataTables.min.css',
                    ),
                    'ZenixadminController_my_wallets' => array(
                        'vendor/chartist/css/chartist.min.css',
                        'vendor/swiper/css/swiper-bundle.min.css',
                        'vendor/owl-carousel/owl.carousel.css',
                    ),
                    'ZenixadminController_app_profile' => array(
                        'vendor/lightgallery/css/lightgallery.min.css',
                    ),
                    'ZenixadminController_post_details' => array(
                        'vendor/lightgallery/css/lightgallery.min.css',
                    ),
                    'ZenixadminController_page_chat' => array(
                        'vendor/chartist/css/chartist.min.css',
                        'vendor/owl-carousel/owl.carousel.css',
                    ),
                    'ZenixadminController_project_list' => array(
                        'vendor/chartist/css/chartist.min.css',
                    ),
                    'ZenixadminController_project_card' => array(
                    ),
                    'ZenixadminController_contact_list' => array(
                        'vendor/datatables/css/jquery.dataTables.min.css',
                        'vendor/chartist/css/chartist.min.css',
                    ),
                    'ZenixadminController_contact_card' => array(
                        'vendor/chartist/css/chartist.min.css',
                        'vendor/owl-carousel/owl.carousel.css',
                    ),
                    'ZenixadminController_app_calender' => array(
                        'vendor/fullcalendar/css/main.min.css',
                    ),
                    'ZenixadminController_chart_chartist' => array(
                        'vendor/chartist/css/chartist.min.css',
                    ),
                    'ZenixadminController_chart_chartjs' => array(
                    ),
                    'ZenixadminController_chart_flot' => array(

                    ),
                    'ZenixadminController_chart_morris' => array(
                    ),
                    'ZenixadminController_chart_peity' => array(
                    ),
                    'ZenixadminController_chart_sparkline' => array(
                    ),
                    'ZenixadminController_ecom_checkout' => array(
                    ),
                    'ZenixadminController_ecom_customers' => array(
                    ),
                    'ZenixadminController_ecom_invoice' => array(
                    ),
                    'ZenixadminController_ecom_product_detail' => array(
                        'vendor/star-rating/star-rating-svg.css',
                        'vendor/owl-carousel/owl.carousel.css',
                    ),
                    'ZenixadminController_ecom_product_grid' => array(
                    ),
                    'ZenixadminController_ecom_product_list' => array(
                        'vendor/star-rating/star-rating-svg.css',
                    ),
                    'ZenixadminController_ecom_product_order' => array(
                    ),
                    'ZenixadminController_email_compose' => array(
                        'vendor/dropzone/dist/dropzone.css',
                    ),
                    'ZenixadminController_email_inbox' => array(
                    ),
                    'ZenixadminController_email_read' => array(
                    ),
                    'ZenixadminController_form_editor_summernote' => array(
                        'vendor/summernote/summernote.css',
                    ),
                    'ZenixadminController_form_element' => array(
                    ),
                    'ZenixadminController_form_pickers' => array(
                        'vendor/bootstrap-daterangepicker/daterangepicker.css',
                        'vendor/clockpicker/css/bootstrap-clockpicker.min.css',
                        'vendor/jquery-asColorPicker/css/asColorPicker.min.css',
                        'vendor/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css',
                        'vendor/pickadate/themes/default.css',
                        'vendor/pickadate/themes/default.date.css',
                        'https://fonts.googleapis.com/icon?family=Material+Icons',
                    ),
                    'ZenixadminController_form_validation_jquery' => array(
                        'vendor/jquery-smartwizard/dist/css/smart_wizard.min.css',
                    ),
                    'ZenixadminController_form_wizard' => array(
                        'vendor/jquery-smartwizard/dist/css/smart_wizard.min.css',
                        'css/penetapan.css',
                    ),
                    'ZenixadminController_map_jqvmap' => array(
                        'vendor/jqvmap/css/jqvmap.min.css',
                    ),
                    'ZenixadminController_table_bootstrap_basic' => array(
                    ),
                    'ZenixadminController_table_datatable_basic' => array(
                        'vendor/datatables/css/jquery.dataTables.min.css',
                    ),
                    'ZenixadminController_uc_lightgallery' => array(
                        'vendor/lightgallery/css/lightgallery.min.css',
                    ),
                    'ZenixadminController_uc_nestable' => array(
                        'vendor/nestable2/css/jquery.nestable.min.css',
                    ),
                    'ZenixadminController_uc_noui_slider' => array(
                        'vendor/nouislider/nouislider.min.css',
                    ),
                    'ZenixadminController_uc_select2' => array(
                        'vendor/select2/css/select2.min.css',
                    ),
                    'ZenixadminController_uc_sweetalert' => array(
                        'vendor/sweetalert2/dist/sweetalert2.min.css',
                    ),
                    'ZenixadminController_uc_toastr' => array(
                        'vendor/toastr/css/toastr.min.css',
                    ),
                    'ZenixadminController_ui_accordion' => array(
                    ),
                    'ZenixadminController_ui_alert' => array(
                    ),
                    'ZenixadminController_ui_badge' => array(
                    ),
                    'ZenixadminController_ui_button' => array(
                    ),
                    'ZenixadminController_ui_button_group' => array(
                    ),
                    'ZenixadminController_ui_card' => array(
                    ),
                    'ZenixadminController_ui_carousel' => array(
                    ),
                    'ZenixadminController_ui_dropdown' => array(
                    ),
                    'ZenixadminController_ui_grid' => array(
                    ),
                    'ZenixadminController_ui_list_group' => array(
                    ),
                    'ZenixadminController_ui_media_object' => array(
                    ),
                    'ZenixadminController_ui_modal' => array(
                    ),
                    'ZenixadminController_ui_pagination' => array(
                    ),
                    'ZenixadminController_ui_popover' => array(
                    ),
                    'ZenixadminController_ui_progressbar' => array(
                    ),
                    'ZenixadminController_ui_tab' => array(
                    ),
                    'ZenixadminController_ui_typography' => array(
                    ),
                    'ZenixadminController_widget_basic' => array(
                        'vendor/chartist/css/chartist.min.css',
                    ),
                    'ZenixadminController_demo_modules_index' => array(
                    ),
                    'ZenixadminController_demo_modules_add' => array(
                    ),
                    'User_management' => array(
                        // 'vendor/datatables/css/jquery.dataTables.min.css',
                        'vendor/jquery-smartwizard/dist/css/smart_wizard.min.css',
                    ),

                ),
                'js' => array(
                    'ZenixadminController_dashboard_1' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/peity/jquery.peity.min.js',
                        'vendor/apexchart/apexchart.js',
                        'vendor/owl-carousel/owl.carousel.js',
                        'js/dashboard/dashboard-1.js',
                    ),
                    'ZenixadminController_dashboard_2' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/peity/jquery.peity.min.js',
                        'vendor/apexchart/apexchart.js',
                        'vendor/webticker/jquery.webticker.min.js',
                        'js/dashboard/dashboard-2.js',
                        'vendor/owl-carousel/owl.carousel.js',
                    ),
                    'ZenixadminController_coin_details' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/apexchart/apexchart.js',
                        'js/dashboard/coin-details.js',
                        'vendor/moment/moment.min.js',
                        'vendor/bootstrap-daterangepicker/daterangepicker.js',
                    ),
                    'ZenixadminController_my_wallets' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/peity/jquery.peity.min.js',
                        'vendor/apexchart/apexchart.js',
                        'js/dashboard/my-wallet.js',
                        'vendor/owl-carousel/owl.carousel.js',
                        'vendor/swiper/js/swiper-bundle.min.js',
                    ),
                    'ZenixadminController_tranasactions' => array(
                        'vendor/datatables/js/jquery.dataTables.min.js',
                        // 'js/plugins-init/datatables.init.js',
                    ),
                    'ZenixadminController_portofolio' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/apexchart/apexchart.js',
                        'js/dashboard/portofolio.js',
                    ),
                    'ZenixadminController_market_capital' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/peity/jquery.peity.min.js',
                        'vendor/apexchart/apexchart.js',
                        'vendor/datatables/js/jquery.dataTables.min.js',
                        // 'js/plugins-init/datatables.init.js',
                        'js/dashboard/market-capital.js',
                    ),
                    'ZenixadminController_app_calender' => array(
                        'vendor/moment/moment.min.js',
                        'vendor/fullcalendar/js/main.min.js',
                        'js/plugins-init/fullcalendar-init.js',
                    ),
                    'ZenixadminController_app_profile' => array(
                        'vendor/lightgallery/js/lightgallery-all.min.js',
                    ),
                    'ZenixadminController_post_details' => array(
                        'vendor/lightgallery/js/lightgallery-all.min.js',
                    ),
                    'ZenixadminController_chart_chartist' => array(
                        'vendor/chartist/js/chartist.min.js',
                        'vendor/chartist-plugin-tooltips/js/chartist-plugin-tooltip.min.js',
                        'js/plugins-init/chartist-init.js',
                    ),
                    'ZenixadminController_chart_chartjs' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'js/plugins-init/chartjs-init.js',
                    ),
                    'ZenixadminController_chart_flot' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/flot/jquery.flot.js',
                        'vendor/flot/jquery.flot.pie.js',
                        'vendor/flot/jquery.flot.resize.js',
                        'vendor/flot-spline/jquery.flot.spline.min.js',
                        'js/plugins-init/flot-init.js',
                    ),
                    'ZenixadminController_chart_morris' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/raphael/raphael.min.js',
                        'vendor/morris/morris.min.js',
                        'js/plugins-init/morris-init.js',
                    ),
                    'ZenixadminController_chart_peity' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/peity/jquery.peity.min.js',
                        'js/plugins-init/piety-init.js',

                    ),
                    'ZenixadminController_chart_sparkline' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/jquery-sparkline/jquery.sparkline.min.js',
                        'js/plugins-init/sparkline-init.js',
                        'vendor/svganimation/vivus.min.js',
                        'vendor/svganimation/svg.animation.js',
                    ),
                    'ZenixadminController_ecom_checkout' => array(
                    ),
                    'ZenixadminController_ecom_customers' => array(
                        'vendor/highlightjs/highlight.pack.min.js',
                    ),
                    'ZenixadminController_ecom_invoice' => array(
                    ),
                    'ZenixadminController_ecom_product_detail' => array(
                        'vendor/star-rating/jquery.star-rating-svg.js',
                        'vendor/owl-carousel/owl.carousel.js',
                    ),
                    'ZenixadminController_ecom_product_grid' => array(
                    ),
                    'ZenixadminController_ecom_product_list' => array(
                        'vendor/star-rating/jquery.star-rating-svg.js',
                    ),
                    'ZenixadminController_ecom_product_order' => array(
                    ),
                    'ZenixadminController_email_compose' => array(
                        'vendor/dropzone/dist/dropzone.js',
                    ),
                    'ZenixadminController_email_inbox' => array(
                    ),
                    'ZenixadminController_email_read' => array(
                    ),
                    'ZenixadminController_form_editor_summernote' => array(
                        'vendor/ckeditor/ckeditor.js',
                    ),
                    'ZenixadminController_form_element' => array(
                    ),
                    'ZenixadminController_form_pickers' => array(
                        'vendor/moment/moment.min.js',
                        'vendor/bootstrap-daterangepicker/daterangepicker.js',
                        'vendor/clockpicker/js/bootstrap-clockpicker.min.js',
                        'vendor/jquery-asColor/jquery-asColor.min.js',
                        'vendor/jquery-asGradient/jquery-asGradient.min.js',
                        'vendor/jquery-asColorPicker/js/jquery-asColorPicker.min.js',
                        'vendor/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js',
                        'vendor/pickadate/picker.js',
                        'vendor/pickadate/picker.time.js',
                        'vendor/pickadate/picker.date.js',
                        // 'js/plugins-init/bs-daterange-picker-init.js',
                        // 'js/plugins-init/clock-picker-init.js',
                        // 'js/plugins-init/jquery-asColorPicker.init.js',
                        // 'js/plugins-init/material-date-picker-init.js',
                        // 'js/plugins-init/pickadate-init.js',
                    ),
                    'ZenixadminController_form_validation_jquery' => array(
                        'vendor/jquery-steps/build/jquery.steps.min.js',
                        'vendor/jquery-validation/jquery.validate.min.js',
                        'js/plugins-init/jquery.validate-init.js',
                        'vendor/jquery-smartwizard/dist/js/jquery.smartWizard.js',
                        'vendor/jquery-validation/jquery.validate.min.js',
                        'js/plugins-init/jquery.validate-init.js',
                    ),
                    'ZenixadminController_form_wizard' => array(
                        'vendor/jquery-steps/build/jquery.steps.min.js',
                        'vendor/jquery-validation/jquery.validate.min.js',
                        'js/plugins-init/jquery.validate-init.js',
                        'vendor/jquery-smartwizard/dist/js/jquery.smartWizard.js',
                    ),
                    'ZenixadminController_map_jqvmap' => array(
                        'vendor/jqvmap/js/jquery.vmap.min.js',
                        'vendor/jqvmap/js/jquery.vmap.world.js',
                        'vendor/jqvmap/js/jquery.vmap.usa.js',
                        'js/plugins-init/jqvmap-init.js',
                    ),
                    'ZenixadminController_page_chat' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/peity/jquery.peity.min.js',
                        'vendor/apexchart/apexchart.js',
                        'js/dashboard/chat.js',
                        'vendor/owl-carousel/owl.carousel.js',
                    ),
                    'ZenixadminController_page_error_400' => array(
                    ),
                    'ZenixadminController_page_error_403' => array(
                    ),
                    'ZenixadminController_page_error_404' => array(
                    ),
                    'ZenixadminController_page_error_500' => array(
                    ),
                    'ZenixadminController_page_error_503' => array(
                    ),
                    'ZenixadminController_page_forgot_password' => array(
                    ),
                    'ZenixadminController_page_lock_screen' => array(
                        'vendor/deznav/deznav.min.js',
                    ),
                    'ZenixadminController_page_login' => array(
                    ),
                    'ZenixadminController_page_register' => array(
                    ),
                    'ZenixadminController_table_bootstrap_basic' => array(
                    ),
                    'ZenixadminController_table_datatable_basic' => array(
                        'vendor/datatables/js/jquery.dataTables.min.js',
                        // 'js/plugins-init/datatables.init.js',
                        'js/table-double-scroll.js',
                    ),
                    'ZenixadminController_uc_lightgallery' => array(
                        'vendor/lightgallery/js/lightgallery-all.min.js',
                    ),
                    'ZenixadminController_uc_nestable' => array(
                        'vendor/nestable2/js/jquery.nestable.min.js',
                        'js/plugins-init/nestable-init.js',
                    ),
                    'ZenixadminController_uc_noui_slider' => array(
                        'vendor/nouislider/nouislider.min.js',
                        'vendor/wnumb/wNumb.js',
                        'js/plugins-init/nouislider-init.js',
                    ),
                    'ZenixadminController_uc_select2' => array(
                        'vendor/select2/js/select2.full.min.js',
                        'js/plugins-init/select2-init.js',
                    ),
                    'ZenixadminController_uc_sweetalert' => array(
                        'vendor/sweetalert2/dist/sweetalert2.min.js',
                        'js/plugins-init/sweetalert.init.js',
                    ),
                    'ZenixadminController_uc_toastr' => array(
                        'vendor/toastr/js/toastr.min.js',
                        'js/plugins-init/toastr-init.js',
                    ),
                    'ZenixadminController_ui_accordion' => array(
                    ),
                    'ZenixadminController_ui_alert' => array(
                    ),
                    'ZenixadminController_ui_badge' => array(
                    ),
                    'ZenixadminController_ui_button' => array(
                    ),
                    'ZenixadminController_ui_button_group' => array(
                    ),
                    'ZenixadminController_ui_card' => array(
                    ),
                    'ZenixadminController_ui_carousel' => array(
                    ),
                    'ZenixadminController_ui_dropdown' => array(
                    ),
                    'ZenixadminController_ui_grid' => array(
                    ),
                    'ZenixadminController_ui_list_group' => array(
                    ),
                    'ZenixadminController_ui_media_object' => array(
                    ),
                    'ZenixadminController_ui_modal' => array(
                    ),
                    'ZenixadminController_ui_pagination' => array(
                    ),
                    'ZenixadminController_ui_popover' => array(
                    ),
                    'ZenixadminController_ui_progressbar' => array(
                    ),
                    'ZenixadminController_ui_tab' => array(
                    ),
                    'ZenixadminController_ui_typography' => array(
                    ),
                    'ZenixadminController_widget_basic' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/apexchart/apexchart.js',
                        'vendor/chartist/js/chartist.min.js',
                        'vendor/chartist-plugin-tooltips/js/chartist-plugin-tooltip.min.js',
                        'vendor/flot/jquery.flot.js',
                        'vendor/flot/jquery.flot.pie.js',
                        'vendor/flot/jquery.flot.resize.js',
                        'vendor/flot-spline/jquery.flot.spline.min.js',
                        'vendor/jquery-sparkline/jquery.sparkline.min.js',
                        'js/plugins-init/sparkline-init.js',
                        'vendor/peity/jquery.peity.min.js',
                        'js/plugins-init/piety-init.js',
                        'js/plugins-init/widgets-script-init.js',
                    ),
                    'ZenixadminController_contact_card' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/peity/jquery.peity.min.js',
                        'vendor/apexchart/apexchart.js',
                        'js/dashboard/contact.js',
                        'vendor/owl-carousel/owl.carousel.js',

                    ),
                    'ZenixadminController_contact_list' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                        'vendor/datatables/js/jquery.dataTables.min.js',
                        // 'js/plugins-init/datatables.init.js',
                    ),
                    'ZenixadminController_project_list' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                    ),
                    'ZenixadminController_project_card' => array(
                        'vendor/chart.js/Chart.bundle.min.js',
                    ),
                    'ZenixadminController_demo_modules_add' => array(
                    ),
                    'User_management' => array(
                        'vendor/jquery-steps/build/jquery.steps.min.js',
                        'vendor/jquery-validation/jquery.validate.min.js',
                        // 'js/plugins-init/jquery.validate-init.js',
                        'vendor/jquery-smartwizard/dist/js/jquery.smartWizard.js',
                        'vendor/jquery-validation/jquery.validate.min.js',
                        'js/plugins-init/jquery.validate-init.js',
                        'vendor/datatables/js/jquery.dataTables.min.js',
                        // 'js/plugins-init/datatables.init.js',
                        'js/table-double-scroll.js',
                    ),

                ),
            ),
        ),
    );
}