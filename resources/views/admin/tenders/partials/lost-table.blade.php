@include('admin.tenders.partials.table-rows', [
    'tendersList' => $tenders, 
    'idPrefix' => 'lost',
    'showStatus' => true
])

