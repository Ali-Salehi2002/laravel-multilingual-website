@include('admin.tenders.partials.table-rows', [
    'tendersList' => $tenders, 
    'idPrefix' => 'participated',
    'showTenderType' => true
])

