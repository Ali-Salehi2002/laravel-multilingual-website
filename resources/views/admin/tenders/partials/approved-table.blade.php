@include('admin.tenders.partials.table-rows', [
    'tendersList' => $tenders, 
    'idPrefix' => 'approved',
    'showStatus' => true
])

