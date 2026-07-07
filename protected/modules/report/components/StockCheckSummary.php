<?php

class StockCheckSummary extends CComponent {

    public $dataProvider;

    public function __construct($dataProvider) {
        $this->dataProvider = $dataProvider;
    }

    public function setupLoading() {

        $dataProvider->sort->defaultOrder = 't.name ASC';
    }

    public function setupPaging($pageSize, $currentPage) {
        $pageSize = (empty($pageSize)) ? 30 : $pageSize;
        $pageSize = ($pageSize <= 0) ? 1 : $pageSize;
        $this->dataProvider->pagination->pageSize = $pageSize;

        $currentPage = (empty($currentPage)) ? 0 : $currentPage - 1;
        $this->dataProvider->pagination->currentPage = $currentPage;
    }

    public function setupSorting() {

        $this->dataProvider->sort->defaultOrder = 't.product_category_id ASC, t.name ASC';
    }

    public function setupFilter($filters) {

        $this->dataProvider->criteria->compare('t.product_category_id', $filters['productCategoryId']);
        $this->dataProvider->criteria->compare('t.name', $filters['productName'], TRUE);
        $this->dataProvider->criteria->compare('t.size', $filters['size'], TRUE);
        $this->dataProvider->criteria->compare('t.brand_id', $filters['brandId']);
        
    }

}
