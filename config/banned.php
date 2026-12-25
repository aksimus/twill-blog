<?php

use App\Security\BannedIpList;

// banned-ips.txt is per environment and is not in git. A missing file bans nobody.

$list = BannedIpList::fromFile(base_path('banned-ips.txt'));

return [
    'ips' => $list['ips'],
    'cidrs' => $list['cidrs'],
];
