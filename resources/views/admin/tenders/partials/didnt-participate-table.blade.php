@include('admin.tenders.partials.table-rows', [
    'tendersList' => $tenders, 
    'idPrefix' => 'didnt_participate',
    'showStatus' => true
])

