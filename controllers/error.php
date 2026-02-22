<?php
class Error_Controller extends Controller {
    function __construct() {
        parent::__construct();
    }
    function index() {
        $this->view->msg = 'Stránka nebyla nalezena.';
        $this->view->render('error/index');
    }
}
