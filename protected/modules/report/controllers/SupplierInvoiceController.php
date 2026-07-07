<?php

class SupplierInvoiceController extends Controller {

    public function filters() {
        return array(
            'access',
        );
    }

    public function filterAccess($filterChain) {
        if ($filterChain->action->id === 'summary') {
            if (!(Yii::app()->user->checkAccess('administrator')))
                $this->redirect(array('/site/login'));
        }

        $filterChain->run();
    }

    public function actionSummary() {
        $supplierInvoice = Search::bind(new SupplierInvoice('search'), isset($_GET['SupplierInvoice']) ? $_GET['SupplierInvoice'] : array());

        $startDate = (isset($_GET['StartDate'])) ? $_GET['StartDate'] : '';
        $endDate = (isset($_GET['EndDate'])) ? $_GET['EndDate'] : '';
        $pageSize = (isset($_GET['PageSize'])) ? $_GET['PageSize'] : '';
        $currentPage = (isset($_GET['page'])) ? $_GET['page'] : '';
        $currentSort = (isset($_GET['sort'])) ? $_GET['sort'] : '';

        $supplierInvoiceSummary = new SupplierInvoiceSummary($supplierInvoice->search());
        $supplierInvoiceSummary->setupLoading();
        $supplierInvoiceSummary->setupPaging($pageSize, $currentPage);
        $supplierInvoiceSummary->setupSorting();
        $supplierInvoiceSummary->setupFilter($startDate, $endDate);

        $this->render('summary', array(
            'supplierInvoice' => $supplierInvoice,
            'supplierInvoiceSummary' => $supplierInvoiceSummary,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentSort' => $currentSort,
        ));
    }

}