<?php
/**
 * 파일 정보 조회 API
 */

header('Content-Type: application/json; charset=utf-8');

 = __DIR__ . '/../index.html';
 = __DIR__ . '/../backups/';

 = [
    'success' => false,
    'data' => []
];

if (file_exists()) {
     = filemtime();
     = filesize();
     = file_get_contents();
     = md5();
    
    ['success'] = true;
    ['data'] = [
        'file_path' => '/var/www/openwp_kiam/landing/ailanding_251213/index.html',
        'last_modified' => date('Y-m-d H:i:s', ),
        'file_size' => number_format( / 1024 / 1024, 2) . ' MB',
        'checksum' => ,
        'history' => []
    ];
    
    // 백업 파일 히스토리 조회
    if (is_dir()) {
         = scandir();
        usort(, function(, ) {
            return filemtime( . ) - filemtime( . );
        });
        
         = [];
         = 0;
        foreach ( as ) {
            if ( !== '.' &&  !== '..' &&  < 10) {
                 =  . ;
                 = filemtime();
                 = filesize();
                
                [] = [
                    'time' => date('Y-m-d H:i', ),
                    'size' => number_format( / 1024 / 1024, 2) . ' MB',
                    'file' => 
                ];
                ++;
            }
        }
        
        ['data']['history'] = ;
    }
} else {
    ['success'] = false;
    ['message'] = '파일을 찾을 수 없습니다';
}

echo json_encode();
?>
