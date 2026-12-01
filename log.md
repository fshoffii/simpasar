//Pedagang
# InvalidArgumentException - Internal Server Error

View [default] not found.

PHP 8.5.12
Laravel 13.42.0
127.0.0.1:8000

## Stack Trace

0 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:138
1 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:91
2 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:75
3 - vendor/laravel/framework/src/Illuminate/View/Factory.php:150
4 - vendor/laravel/framework/src/Illuminate/Pagination/LengthAwarePaginator.php:102
5 - vendor/laravel/framework/src/Illuminate/Pagination/LengthAwarePaginator.php:90
6 - resources/views/pedagang/lapak.blade.php:14
7 - vendor/laravel/framework/src/Illuminate/Filesystem/Filesystem.php:127
8 - vendor/laravel/framework/src/Illuminate/Filesystem/Filesystem.php:128
9 - vendor/laravel/framework/src/Illuminate/View/Engines/PhpEngine.php:57
10 - vendor/laravel/framework/src/Illuminate/View/Engines/CompilerEngine.php:76
11 - vendor/laravel/framework/src/Illuminate/View/View.php:208
12 - vendor/laravel/framework/src/Illuminate/View/View.php:191
13 - vendor/laravel/framework/src/Illuminate/View/View.php:160
14 - vendor/laravel/framework/src/Illuminate/Http/Response.php:82
15 - vendor/laravel/framework/src/Illuminate/Http/Response.php:40
16 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:954
17 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:921
18 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
19 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
20 - vendor/spatie/laravel-permission/src/Middleware/RoleMiddleware.php:42
21 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
22 - app/Http/Middleware/PastikanAkunAktif.php:20
23 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
24 - vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php:52
25 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
26 - vendor/laravel/framework/src/Illuminate/Auth/Middleware/Authenticate.php:63
27 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
28 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php:104
29 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
30 - vendor/laravel/framework/src/Illuminate/View/Middleware/ShareErrorsFromSession.php:48
31 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
32 - vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:120
33 - vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:63
34 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
35 - vendor/laravel/framework/src/Illuminate/Cookie/Middleware/AddQueuedCookiesToResponse.php:36
36 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
37 - vendor/laravel/framework/src/Illuminate/Cookie/Middleware/EncryptCookies.php:74
38 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
39 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
40 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
41 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:813
42 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:777
43 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:766
44 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:200
45 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
46 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
47 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php:31
48 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
49 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
50 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:51
51 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
52 - vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php:27
53 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
54 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php:110
55 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
56 - vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php:61
57 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
58 - vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php:58
59 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
60 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php:22
61 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
62 - vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php:28
63 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
64 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
65 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:175
66 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:144
67 - vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
68 - public/index.php:13
69 - vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23


## Request

GET /pedagang/lapak

## Headers

* **host**: 127.0.0.1:8000
* **connection**: keep-alive
* **sec-ch-ua**: "Not-A.Brand";v="99", "Brave";v="157", "Chromium";v="157"
* **sec-ch-ua-mobile**: ?0
* **sec-ch-ua-platform**: "Linux"
* **upgrade-insecure-requests**: 1
* **user-agent**: Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36
* **accept**: text/html,application/xhtml+xml,application/xml;q=0.9,image/jxl,image/avif,image/webp,image/apng,*/*;q=0.8
* **sec-gpc**: 1
* **sec-fetch-site**: same-origin
* **sec-fetch-mode**: navigate
* **sec-fetch-user**: ?1
* **sec-fetch-dest**: document
* **referer**: http://127.0.0.1:8000/profil
* **accept-encoding**: gzip, deflate, br, zstd
* **accept-language**: en-US,en;q=0.9
* **cookie**: auth_token=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJhdXRoZW50aWNhdGVkIjp0cnVlLCJvaWRjIjpmYWxzZSwic2FtbCI6ZmFsc2UsImlhdCI6MTc5NDg0Mzc0MCwiZXhwIjoxNzk0OTMwMTQwfQ.Ihb0h_3BDixHTHI6ZkMylXP2m0knP51gffoQtXpiMdU; XSRF-TOKEN=eyJpdiI6ImFXZzVjb3lyUE1QUGFZUCswRmY3bXc9PSIsInZhbHVlIjoieUticW1ySGtjanhlVG9sdFdleS9lVGtsOWcyRHkycXpVR2hVWUV4Y1JrL3pZMWZGRUdlbkVCMGN2N3pxbWRxY3htODNLNGFOQ3lzZEdKbkpqSGQwdzZNVHJQZlNSRjN1c0xBYUQ2ejhJMkVmSmhadGlEdm9LQWN3L3dwSVdRM3MiLCJtYWMiOiIzMmI3NTk1MzEzZWE4ZTM3YjM4MTRlM2MzNzQ5Nzk2NTkzNjE1MWFmNjFjNjk5NWQ2ZWM1MzVhMDFlMjdhMWY1IiwidGFnIjoiIn0%3D; simpasar-session=eyJpdiI6ImpXekEwMWhaRWFTbEpjY3B1QTliS3c9PSIsInZhbHVlIjoiY3FRTVBTYXoyYkNkUjAvMDZPTm1OaGNXWUZmT1YvWGxzMFIxUFg0Q0k2MzJpNVlGWHZCaW1jbWlJWFhkakFmNHg4SEFvK1p1UXppUW5tWEZIL3F2N0g5TnFQNFBqUVcvZnBmRms5RHJ2T2pPdGVqc1RSWHdYbGtMSWNNT1U0VDAiLCJtYWMiOiI4MmRkNzE3MjZjODBlOWFlZDYyMzdiNWQxZjFlNGNiMGViNmY4MzU1YzI2MjlmZjFhNmFlZjA5NmRhYjUxNjk0IiwidGFnIjoiIn0%3D

## Route Context

controller: App\Http\Controllers\Pedagang\RentalController@lapak
route name: pedagang.lapak
middleware: web, auth, aktif, role:pedagang

## Route Parameters

No route parameter data available.

## Database Queries

* mariadb - select * from `users` where `id` = 3 limit 1 (0.55 ms)
* mariadb - select `roles`.*, `model_has_roles`.`model_id` as `pivot_model_id`, `model_has_roles`.`role_id` as `pivot_role_id`, `model_has_roles`.`model_type` as `pivot_model_type` from `roles` inner join `model_has_roles` on `roles`.`id` = `model_has_roles`.`role_id` where `model_has_roles`.`model_id` in (3) and `model_has_roles`.`model_type` = 'App\Models\User' (0.22 ms)
* mariadb - select count(*) as `aggregate` from `market_slots` where `status_hunian` = 'kosong' and `status_kondisi` = 'baik' and exists (select * from `market_zones` where `market_slots`.`id_zona` = `market_zones`.`id` and exists (select * from `markets` where `market_zones`.`id_pasar` = `markets`.`id` and `status` = 'aktif')) (0.26 ms)
* mariadb - select * from `market_slots` where `status_hunian` = 'kosong' and `status_kondisi` = 'baik' and exists (select * from `market_zones` where `market_slots`.`id_zona` = `market_zones`.`id` and exists (select * from `markets` where `market_zones`.`id_pasar` = `markets`.`id` and `status` = 'aktif')) order by `id_zona` asc, `kode_slot` asc limit 20 offset 0 (0.28 ms)
* mariadb - select * from `market_zones` where `market_zones`.`id` in (1) (0.12 ms)
* mariadb - select * from `markets` where `markets`.`id` in (1) (0.11 ms)
* mariadb - select * from `markets` where `status` = 'aktif' (0.1 ms)



//admin
# InvalidArgumentException - Internal Server Error

View [default] not found.

PHP 8.5.12
Laravel 13.42.0
127.0.0.1:8000

## Stack Trace

0 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:138
1 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:91
2 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:75
3 - vendor/laravel/framework/src/Illuminate/View/Factory.php:150
4 - vendor/laravel/framework/src/Illuminate/Pagination/LengthAwarePaginator.php:102
5 - vendor/laravel/framework/src/Illuminate/Pagination/LengthAwarePaginator.php:90
6 - resources/views/admin/pedagang.blade.php:16
7 - vendor/laravel/framework/src/Illuminate/Filesystem/Filesystem.php:127
8 - vendor/laravel/framework/src/Illuminate/Filesystem/Filesystem.php:128
9 - vendor/laravel/framework/src/Illuminate/View/Engines/PhpEngine.php:57
10 - vendor/laravel/framework/src/Illuminate/View/Engines/CompilerEngine.php:76
11 - vendor/laravel/framework/src/Illuminate/View/View.php:208
12 - vendor/laravel/framework/src/Illuminate/View/View.php:191
13 - vendor/laravel/framework/src/Illuminate/View/View.php:160
14 - vendor/laravel/framework/src/Illuminate/Http/Response.php:82
15 - vendor/laravel/framework/src/Illuminate/Http/Response.php:40
16 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:954
17 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:921
18 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
19 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
20 - vendor/spatie/laravel-permission/src/Middleware/RoleMiddleware.php:42
21 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
22 - app/Http/Middleware/PastikanAkunAktif.php:20
23 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
24 - vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php:52
25 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
26 - vendor/laravel/framework/src/Illuminate/Auth/Middleware/Authenticate.php:63
27 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
28 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php:104
29 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
30 - vendor/laravel/framework/src/Illuminate/View/Middleware/ShareErrorsFromSession.php:48
31 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
32 - vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:120
33 - vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:63
34 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
35 - vendor/laravel/framework/src/Illuminate/Cookie/Middleware/AddQueuedCookiesToResponse.php:36
36 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
37 - vendor/laravel/framework/src/Illuminate/Cookie/Middleware/EncryptCookies.php:74
38 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
39 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
40 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
41 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:813
42 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:777
43 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:766
44 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:200
45 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
46 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
47 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php:31
48 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
49 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
50 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:51
51 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
52 - vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php:27
53 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
54 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php:110
55 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
56 - vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php:61
57 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
58 - vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php:58
59 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
60 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php:22
61 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
62 - vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php:28
63 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
64 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
65 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:175
66 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:144
67 - vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
68 - public/index.php:13
69 - vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23


## Request

GET /admin/pedagang

## Headers

* **host**: 127.0.0.1:8000
* **connection**: keep-alive
* **sec-ch-ua**: "Not-A.Brand";v="99", "Brave";v="157", "Chromium";v="157"
* **sec-ch-ua-mobile**: ?0
* **sec-ch-ua-platform**: "Linux"
* **upgrade-insecure-requests**: 1
* **user-agent**: Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36
* **accept**: text/html,application/xhtml+xml,application/xml;q=0.9,image/jxl,image/avif,image/webp,image/apng,*/*;q=0.8
* **sec-gpc**: 1
* **sec-fetch-site**: same-origin
* **sec-fetch-mode**: navigate
* **sec-fetch-user**: ?1
* **sec-fetch-dest**: document
* **referer**: http://127.0.0.1:8000/
* **accept-encoding**: gzip, deflate, br, zstd
* **accept-language**: en-US,en;q=0.9
* **cookie**: auth_token=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJhdXRoZW50aWNhdGVkIjp0cnVlLCJvaWRjIjpmYWxzZSwic2FtbCI6ZmFsc2UsImlhdCI6MTc5NDg0Mzc0MCwiZXhwIjoxNzk0OTMwMTQwfQ.Ihb0h_3BDixHTHI6ZkMylXP2m0knP51gffoQtXpiMdU; remember_web_59ba36addc2b2f9401580f014c7f58ea4e30989d=eyJpdiI6IkpzMjBOV25rTy94OXMzTG83UHNJaFE9PSIsInZhbHVlIjoiM2dLTUxmVWtEOHdsZ0dyTGRZTzNQWm4zcCtvVkpORmdFRFZVVCtKTU1kbDgzRUhaN00rcUorK1BoSGxQZjRQMjJyL3ArRXBoQzJIQWF2aDFTK1BNdDdwNlR0WXdzd2JsWHdqYzNvOGg2Sk9sRk9BekNoN1BrdXllM3RsMTVBbGRQeVMvVHRPaXI2TmlCRlVWWWU0TEFqWmY4bXRVSThXbjM0VGJ1THZGQklqcVp1M3hqcjJjZXNaTkZlU0JHWnE0b1NIcmc1bmxZUWlWKzJWVTN1TWJuYzkyTWdkMExRYlRFOHVrNytmYkoyOD0iLCJtYWMiOiI3YmI1YjUxOWQzM2IyYTIwZGE3ZTU0NWNlMWYzNDNjZjJkYjIwY2ExMjcxYzZlNzJjMGQwOTUwNGJlYTZiYjVjIiwidGFnIjoiIn0%3D; XSRF-TOKEN=eyJpdiI6InczWUJJUjZMUDdCM3NaazBtS1c4UGc9PSIsInZhbHVlIjoiL3ZhNHBDMVI3dnFHY2daWjZEY0NzZ2FWNktBNERRTkozZkxLZmcwek1hWVNXNThJbHpPSy85UVllU3ZrZnFERHovUURncUNORTAzdThuTURpQTFHdFFwYUhuYjhtR3k5WGxjRS9YSHk4NHRndGRMY1pBb0FqV3Q4ckhtRk9YNk4iLCJtYWMiOiIxYjVjYmQzYTNjYWNkNDVkZmZhZTIzYmFkMjg3MTIzNjU4OGFkYzMxNmU1NDJiMzNkMjEyZGExNmY0N2YxNDc4IiwidGFnIjoiIn0%3D; simpasar-session=eyJpdiI6IlpZYjJHV1Rkd2pQMWJZQVJERDg3NVE9PSIsInZhbHVlIjoiUEd4ZWFDeWhFd1ZRemN4UXFVSk5jczFwVVNWYzBGU3hvN0ZQSktFQlNDYTh2SDhBZGlKVUVvZHdYL0dGWFJhRGwrd291R2tzQU1VVEVRQVhIREdHMHgwQkxzUHllcUd0WmZhRjh3MW9VVks4WXVYVHk3VUpQeUpNOFAweDZiVWgiLCJtYWMiOiJlZjdiYjVlZjk0OGVmNWMzODU4NzZiYzk4NzZmZmNlZmRlMTliY2RiZjQ3ZmMwZDQ3Y2ZmMzYyNDc1ZmVjMTNjIiwidGFnIjoiIn0%3D

## Route Context

controller: App\Http\Controllers\Admin\MerchantController@index
route name: admin.pedagang
middleware: web, auth, aktif, role:admin

## Route Parameters

No route parameter data available.

## Database Queries

* mariadb - select * from `users` where `id` = 2 limit 1 (0.54 ms)
* mariadb - select `roles`.*, `model_has_roles`.`model_id` as `pivot_model_id`, `model_has_roles`.`role_id` as `pivot_role_id`, `model_has_roles`.`model_type` as `pivot_model_type` from `roles` inner join `model_has_roles` on `roles`.`id` = `model_has_roles`.`role_id` where `model_has_roles`.`model_id` in (2) and `model_has_roles`.`model_type` = 'App\Models\User' (0.23 ms)
* mariadb - select count(*) as `aggregate` from `merchants` where `status_verifikasi` = 'tertunda' (0.16 ms)
* mariadb - select * from `merchants` where `status_verifikasi` = 'tertunda' order by `id` desc limit 20 offset 0 (0.17 ms)
* mariadb - select * from `users` where `users`.`id` in (3) (0.12 ms)



# InvalidArgumentException - Internal Server Error

View [default] not found.

PHP 8.5.12
Laravel 13.42.0
127.0.0.1:8000

## Stack Trace

0 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:138
1 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:91
2 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:75
3 - vendor/laravel/framework/src/Illuminate/View/Factory.php:150
4 - vendor/laravel/framework/src/Illuminate/Pagination/LengthAwarePaginator.php:102
5 - vendor/laravel/framework/src/Illuminate/Pagination/LengthAwarePaginator.php:90
6 - resources/views/admin/pengajuan.blade.php:13
7 - vendor/laravel/framework/src/Illuminate/Filesystem/Filesystem.php:127
8 - vendor/laravel/framework/src/Illuminate/Filesystem/Filesystem.php:128
9 - vendor/laravel/framework/src/Illuminate/View/Engines/PhpEngine.php:57
10 - vendor/laravel/framework/src/Illuminate/View/Engines/CompilerEngine.php:76
11 - vendor/laravel/framework/src/Illuminate/View/View.php:208
12 - vendor/laravel/framework/src/Illuminate/View/View.php:191
13 - vendor/laravel/framework/src/Illuminate/View/View.php:160
14 - vendor/laravel/framework/src/Illuminate/Http/Response.php:82
15 - vendor/laravel/framework/src/Illuminate/Http/Response.php:40
16 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:954
17 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:921
18 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
19 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
20 - vendor/spatie/laravel-permission/src/Middleware/RoleMiddleware.php:42
21 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
22 - app/Http/Middleware/PastikanAkunAktif.php:20
23 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
24 - vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php:52
25 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
26 - vendor/laravel/framework/src/Illuminate/Auth/Middleware/Authenticate.php:63
27 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
28 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php:104
29 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
30 - vendor/laravel/framework/src/Illuminate/View/Middleware/ShareErrorsFromSession.php:48
31 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
32 - vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:120
33 - vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:63
34 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
35 - vendor/laravel/framework/src/Illuminate/Cookie/Middleware/AddQueuedCookiesToResponse.php:36
36 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
37 - vendor/laravel/framework/src/Illuminate/Cookie/Middleware/EncryptCookies.php:74
38 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
39 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
40 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
41 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:813
42 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:777
43 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:766
44 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:200
45 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
46 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
47 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php:31
48 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
49 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
50 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:51
51 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
52 - vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php:27
53 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
54 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php:110
55 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
56 - vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php:61
57 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
58 - vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php:58
59 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
60 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php:22
61 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
62 - vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php:28
63 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
64 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
65 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:175
66 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:144
67 - vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
68 - public/index.php:13
69 - vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23


## Request

GET /admin/pengajuan

## Headers

* **host**: 127.0.0.1:8000
* **connection**: keep-alive
* **sec-ch-ua**: "Not-A.Brand";v="99", "Brave";v="157", "Chromium";v="157"
* **sec-ch-ua-mobile**: ?0
* **sec-ch-ua-platform**: "Linux"
* **upgrade-insecure-requests**: 1
* **user-agent**: Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36
* **accept**: text/html,application/xhtml+xml,application/xml;q=0.9,image/jxl,image/avif,image/webp,image/apng,*/*;q=0.8
* **sec-gpc**: 1
* **sec-fetch-site**: same-origin
* **sec-fetch-mode**: navigate
* **sec-fetch-user**: ?1
* **sec-fetch-dest**: document
* **referer**: http://127.0.0.1:8000/
* **accept-encoding**: gzip, deflate, br, zstd
* **accept-language**: en-US,en;q=0.9
* **cookie**: auth_token=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJhdXRoZW50aWNhdGVkIjp0cnVlLCJvaWRjIjpmYWxzZSwic2FtbCI6ZmFsc2UsImlhdCI6MTc5NDg0Mzc0MCwiZXhwIjoxNzk0OTMwMTQwfQ.Ihb0h_3BDixHTHI6ZkMylXP2m0knP51gffoQtXpiMdU; remember_web_59ba36addc2b2f9401580f014c7f58ea4e30989d=eyJpdiI6IkpzMjBOV25rTy94OXMzTG83UHNJaFE9PSIsInZhbHVlIjoiM2dLTUxmVWtEOHdsZ0dyTGRZTzNQWm4zcCtvVkpORmdFRFZVVCtKTU1kbDgzRUhaN00rcUorK1BoSGxQZjRQMjJyL3ArRXBoQzJIQWF2aDFTK1BNdDdwNlR0WXdzd2JsWHdqYzNvOGg2Sk9sRk9BekNoN1BrdXllM3RsMTVBbGRQeVMvVHRPaXI2TmlCRlVWWWU0TEFqWmY4bXRVSThXbjM0VGJ1THZGQklqcVp1M3hqcjJjZXNaTkZlU0JHWnE0b1NIcmc1bmxZUWlWKzJWVTN1TWJuYzkyTWdkMExRYlRFOHVrNytmYkoyOD0iLCJtYWMiOiI3YmI1YjUxOWQzM2IyYTIwZGE3ZTU0NWNlMWYzNDNjZjJkYjIwY2ExMjcxYzZlNzJjMGQwOTUwNGJlYTZiYjVjIiwidGFnIjoiIn0%3D; XSRF-TOKEN=eyJpdiI6Im50Z044N0oyam5Xa3hBemRFSVZMbVE9PSIsInZhbHVlIjoiMDY2VlVjYzI0VlUxUkIyOTJNd21vOUNrRWxDK3pUOXhEc1A4Wm9BY1V0NisxN2o2Y3kvZjFTMzlrV3MxTXd2WG4wOGhtRWFxbFRGT2VkVE92NHZqNldwd2JTNnIrc1FRMmJWVFc1Y1h1YnRjOHlicEJtaFNsT3J1VTFnWW5sNVkiLCJtYWMiOiI3ZTIzOWEwNWVhYTRmODM1ZTU2NDNmNDhiYWE4YTQwODMzMjQwYThmMGU5ZDg0OGMzY2I2ZGEyOWJjZTBlMGI1IiwidGFnIjoiIn0%3D; simpasar-session=eyJpdiI6ImNVNU0wNlJrdDJvcVQ4TFBuVFM2SkE9PSIsInZhbHVlIjoiclZGQVlHZlNHb1RMLzNOV0h0WHQxbVQ4QjNqaVJZL2YvazBIZ1YvSHJSYUJ5S29BSTdNQXV6UWdRNEJKUHovY2k4YnA2OTF6MlNpdUhvY01CbEhXSEJpYXBSZ1F2TmVwTTQvNzJXTXV2cWRKY0lKQTJOQW5oeGxuLys4S1VIQ3IiLCJtYWMiOiIzZTkwZjU0YmNjNzc4OWYwMmI0NzI2ZjNjYjliM2Y4NTFkYzkxZjExZjc3MTUwMGRlMDRmYTkwZmE4YTU5ZDhjIiwidGFnIjoiIn0%3D

## Route Context

controller: App\Http\Controllers\Admin\RequestController@index
route name: admin.pengajuan
middleware: web, auth, aktif, role:admin

## Route Parameters

No route parameter data available.

## Database Queries

* mariadb - select * from `users` where `id` = 2 limit 1 (0.53 ms)
* mariadb - select `roles`.*, `model_has_roles`.`model_id` as `pivot_model_id`, `model_has_roles`.`role_id` as `pivot_role_id`, `model_has_roles`.`model_type` as `pivot_model_type` from `roles` inner join `model_has_roles` on `roles`.`id` = `model_has_roles`.`role_id` where `model_has_roles`.`model_id` in (2) and `model_has_roles`.`model_type` = 'App\Models\User' (0.23 ms)
* mariadb - select count(*) as `aggregate` from `rental_requests` where exists (select * from `market_slots` where `rental_requests`.`id_slot` = `market_slots`.`id` and exists (select * from `market_zones` where `market_slots`.`id_zona` = `market_zones`.`id` and `id_pasar` = 1)) and `status` = 'tertunda' (0.23 ms)




# InvalidArgumentException - Internal Server Error

View [default] not found.

PHP 8.5.12
Laravel 13.42.0
127.0.0.1:8000

## Stack Trace

0 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:138
1 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:91
2 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:75
3 - vendor/laravel/framework/src/Illuminate/View/Factory.php:150
4 - vendor/laravel/framework/src/Illuminate/Pagination/LengthAwarePaginator.php:102
5 - vendor/laravel/framework/src/Illuminate/Pagination/LengthAwarePaginator.php:90
6 - resources/views/admin/skrd.blade.php:28
7 - vendor/laravel/framework/src/Illuminate/Filesystem/Filesystem.php:127
8 - vendor/laravel/framework/src/Illuminate/Filesystem/Filesystem.php:128
9 - vendor/laravel/framework/src/Illuminate/View/Engines/PhpEngine.php:57
10 - vendor/laravel/framework/src/Illuminate/View/Engines/CompilerEngine.php:76
11 - vendor/laravel/framework/src/Illuminate/View/View.php:208
12 - vendor/laravel/framework/src/Illuminate/View/View.php:191
13 - vendor/laravel/framework/src/Illuminate/View/View.php:160
14 - vendor/laravel/framework/src/Illuminate/Http/Response.php:82
15 - vendor/laravel/framework/src/Illuminate/Http/Response.php:40
16 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:954
17 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:921
18 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
19 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
20 - vendor/spatie/laravel-permission/src/Middleware/RoleMiddleware.php:42
21 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
22 - app/Http/Middleware/PastikanAkunAktif.php:20
23 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
24 - vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php:52
25 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
26 - vendor/laravel/framework/src/Illuminate/Auth/Middleware/Authenticate.php:63
27 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
28 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php:104
29 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
30 - vendor/laravel/framework/src/Illuminate/View/Middleware/ShareErrorsFromSession.php:48
31 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
32 - vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:120
33 - vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:63
34 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
35 - vendor/laravel/framework/src/Illuminate/Cookie/Middleware/AddQueuedCookiesToResponse.php:36
36 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
37 - vendor/laravel/framework/src/Illuminate/Cookie/Middleware/EncryptCookies.php:74
38 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
39 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
40 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
41 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:813
42 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:777
43 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:766
44 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:200
45 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
46 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
47 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php:31
48 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
49 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
50 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:51
51 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
52 - vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php:27
53 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
54 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php:110
55 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
56 - vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php:61
57 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
58 - vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php:58
59 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
60 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php:22
61 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
62 - vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php:28
63 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
64 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
65 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:175
66 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:144
67 - vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
68 - public/index.php:13
69 - vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23


## Request

GET /admin/skrd

## Headers

* **host**: 127.0.0.1:8000
* **connection**: keep-alive
* **sec-ch-ua**: "Not-A.Brand";v="99", "Brave";v="157", "Chromium";v="157"
* **sec-ch-ua-mobile**: ?0
* **sec-ch-ua-platform**: "Linux"
* **upgrade-insecure-requests**: 1
* **user-agent**: Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36
* **accept**: text/html,application/xhtml+xml,application/xml;q=0.9,image/jxl,image/avif,image/webp,image/apng,*/*;q=0.8
* **sec-gpc**: 1
* **sec-fetch-site**: same-origin
* **sec-fetch-mode**: navigate
* **sec-fetch-user**: ?1
* **sec-fetch-dest**: document
* **referer**: http://127.0.0.1:8000/
* **accept-encoding**: gzip, deflate, br, zstd
* **accept-language**: en-US,en;q=0.9
* **cookie**: auth_token=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJhdXRoZW50aWNhdGVkIjp0cnVlLCJvaWRjIjpmYWxzZSwic2FtbCI6ZmFsc2UsImlhdCI6MTc5NDg0Mzc0MCwiZXhwIjoxNzk0OTMwMTQwfQ.Ihb0h_3BDixHTHI6ZkMylXP2m0knP51gffoQtXpiMdU; remember_web_59ba36addc2b2f9401580f014c7f58ea4e30989d=eyJpdiI6IkpzMjBOV25rTy94OXMzTG83UHNJaFE9PSIsInZhbHVlIjoiM2dLTUxmVWtEOHdsZ0dyTGRZTzNQWm4zcCtvVkpORmdFRFZVVCtKTU1kbDgzRUhaN00rcUorK1BoSGxQZjRQMjJyL3ArRXBoQzJIQWF2aDFTK1BNdDdwNlR0WXdzd2JsWHdqYzNvOGg2Sk9sRk9BekNoN1BrdXllM3RsMTVBbGRQeVMvVHRPaXI2TmlCRlVWWWU0TEFqWmY4bXRVSThXbjM0VGJ1THZGQklqcVp1M3hqcjJjZXNaTkZlU0JHWnE0b1NIcmc1bmxZUWlWKzJWVTN1TWJuYzkyTWdkMExRYlRFOHVrNytmYkoyOD0iLCJtYWMiOiI3YmI1YjUxOWQzM2IyYTIwZGE3ZTU0NWNlMWYzNDNjZjJkYjIwY2ExMjcxYzZlNzJjMGQwOTUwNGJlYTZiYjVjIiwidGFnIjoiIn0%3D; XSRF-TOKEN=eyJpdiI6IjZ5RjRMY0J3MlNGbUtrMmgrMzNIamc9PSIsInZhbHVlIjoiSHhPeUNZQlh5amNkbTVZM3kwNTFzSFp3UEdmbnV5eGd5VXRlUUxvMDZsSFpWVVdYVTdSck9iRDhzbk5kLzFDenExV2lUaDErV1BTYmFrV3ZnNXQ2blBOY29YREd2d2xlK0o3OUR3bnc0dEgvaTIrTmdNUUdCcEp1Vy9kcnNOL3YiLCJtYWMiOiIzN2M3NTllOGVhZWNmNzdiOWU0MTcxY2NkNWRmNDU5YThjOTlmNjk1YmM0OTYxZThkYjcxOTkwM2VhNTU0MmI5IiwidGFnIjoiIn0%3D; simpasar-session=eyJpdiI6IlVMelJ2Zkc1Y1VKRWRMWk51dk5nL0E9PSIsInZhbHVlIjoiU3RZRzB0WVphckNOVWZQU21CeFZ0NWtuazJGeGc5dHRLQnk5SUIyREozRjJOa3YwTjQ1azZtRkRDNEpwYy82ckh1cDdrTXFsell3QlVkT2N4QStTZXBsWFU1WG1mSXFCSHBySFBIMlpJNDJyKzBZNFFpTjJvOER4UmJBd01FY3oiLCJtYWMiOiJmOTA0NjIxNTVhMTBkNTE2ZGEwYzBlZTJkY2Y5N2YwNDE5OTE3ZTJjYmM5MDA0YzcwNDlhZmNkNDZmZTEzYTA0IiwidGFnIjoiIn0%3D

## Route Context

controller: App\Http\Controllers\Admin\SkrdController@index
route name: admin.skrd
middleware: web, auth, aktif, role:admin

## Route Parameters

No route parameter data available.

## Database Queries

* mariadb - select * from `users` where `id` = 2 limit 1 (0.55 ms)
* mariadb - select `roles`.*, `model_has_roles`.`model_id` as `pivot_model_id`, `model_has_roles`.`role_id` as `pivot_role_id`, `model_has_roles`.`model_type` as `pivot_model_type` from `roles` inner join `model_has_roles` on `roles`.`id` = `model_has_roles`.`role_id` where `model_has_roles`.`model_id` in (2) and `model_has_roles`.`model_type` = 'App\Models\User' (0.24 ms)
* mariadb - select count(*) as `aggregate` from `skrd_documents` where `id_pasar` = 1 and `status` = 'belum_dibayar' (0.17 ms)




# InvalidArgumentException - Internal Server Error

View [default] not found.

PHP 8.5.12
Laravel 13.42.0
127.0.0.1:8000

## Stack Trace

0 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:138
1 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:91
2 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:75
3 - vendor/laravel/framework/src/Illuminate/View/Factory.php:150
4 - vendor/laravel/framework/src/Illuminate/Pagination/LengthAwarePaginator.php:102
5 - vendor/laravel/framework/src/Illuminate/Pagination/LengthAwarePaginator.php:90
6 - resources/views/admin/laporan.blade.php:10
7 - vendor/laravel/framework/src/Illuminate/Filesystem/Filesystem.php:127
8 - vendor/laravel/framework/src/Illuminate/Filesystem/Filesystem.php:128
9 - vendor/laravel/framework/src/Illuminate/View/Engines/PhpEngine.php:57
10 - vendor/laravel/framework/src/Illuminate/View/Engines/CompilerEngine.php:76
11 - vendor/laravel/framework/src/Illuminate/View/View.php:208
12 - vendor/laravel/framework/src/Illuminate/View/View.php:191
13 - vendor/laravel/framework/src/Illuminate/View/View.php:160
14 - vendor/laravel/framework/src/Illuminate/Http/Response.php:82
15 - vendor/laravel/framework/src/Illuminate/Http/Response.php:40
16 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:954
17 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:921
18 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
19 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
20 - vendor/spatie/laravel-permission/src/Middleware/RoleMiddleware.php:42
21 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
22 - app/Http/Middleware/PastikanAkunAktif.php:20
23 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
24 - vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php:52
25 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
26 - vendor/laravel/framework/src/Illuminate/Auth/Middleware/Authenticate.php:63
27 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
28 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php:104
29 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
30 - vendor/laravel/framework/src/Illuminate/View/Middleware/ShareErrorsFromSession.php:48
31 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
32 - vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:120
33 - vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:63
34 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
35 - vendor/laravel/framework/src/Illuminate/Cookie/Middleware/AddQueuedCookiesToResponse.php:36
36 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
37 - vendor/laravel/framework/src/Illuminate/Cookie/Middleware/EncryptCookies.php:74
38 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
39 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
40 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
41 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:813
42 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:777
43 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:766
44 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:200
45 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
46 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
47 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php:31
48 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
49 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
50 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:51
51 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
52 - vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php:27
53 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
54 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php:110
55 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
56 - vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php:61
57 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
58 - vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php:58
59 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
60 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php:22
61 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
62 - vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php:28
63 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
64 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
65 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:175
66 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:144
67 - vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
68 - public/index.php:13
69 - vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23


## Request

GET /admin/laporan

## Headers

* **host**: 127.0.0.1:8000
* **connection**: keep-alive
* **sec-ch-ua**: "Not-A.Brand";v="99", "Brave";v="157", "Chromium";v="157"
* **sec-ch-ua-mobile**: ?0
* **sec-ch-ua-platform**: "Linux"
* **upgrade-insecure-requests**: 1
* **user-agent**: Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36
* **accept**: text/html,application/xhtml+xml,application/xml;q=0.9,image/jxl,image/avif,image/webp,image/apng,*/*;q=0.8
* **sec-gpc**: 1
* **sec-fetch-site**: same-origin
* **sec-fetch-mode**: navigate
* **sec-fetch-user**: ?1
* **sec-fetch-dest**: document
* **referer**: http://127.0.0.1:8000/
* **accept-encoding**: gzip, deflate, br, zstd
* **accept-language**: en-US,en;q=0.9
* **cookie**: auth_token=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJhdXRoZW50aWNhdGVkIjp0cnVlLCJvaWRjIjpmYWxzZSwic2FtbCI6ZmFsc2UsImlhdCI6MTc5NDg0Mzc0MCwiZXhwIjoxNzk0OTMwMTQwfQ.Ihb0h_3BDixHTHI6ZkMylXP2m0knP51gffoQtXpiMdU; remember_web_59ba36addc2b2f9401580f014c7f58ea4e30989d=eyJpdiI6IkpzMjBOV25rTy94OXMzTG83UHNJaFE9PSIsInZhbHVlIjoiM2dLTUxmVWtEOHdsZ0dyTGRZTzNQWm4zcCtvVkpORmdFRFZVVCtKTU1kbDgzRUhaN00rcUorK1BoSGxQZjRQMjJyL3ArRXBoQzJIQWF2aDFTK1BNdDdwNlR0WXdzd2JsWHdqYzNvOGg2Sk9sRk9BekNoN1BrdXllM3RsMTVBbGRQeVMvVHRPaXI2TmlCRlVWWWU0TEFqWmY4bXRVSThXbjM0VGJ1THZGQklqcVp1M3hqcjJjZXNaTkZlU0JHWnE0b1NIcmc1bmxZUWlWKzJWVTN1TWJuYzkyTWdkMExRYlRFOHVrNytmYkoyOD0iLCJtYWMiOiI3YmI1YjUxOWQzM2IyYTIwZGE3ZTU0NWNlMWYzNDNjZjJkYjIwY2ExMjcxYzZlNzJjMGQwOTUwNGJlYTZiYjVjIiwidGFnIjoiIn0%3D; XSRF-TOKEN=eyJpdiI6IkltVkVJblQ1RzNrOHFOT3JmOWswNkE9PSIsInZhbHVlIjoiNjRvUElITGpseTNKa00rRW4xMEVmLzMrY2FlcDNOa2YyM0Rsa013dGc5cmcwV3NSaDhkZXk2QXRYMFZlQndSSG1RdjZNRVBVdkZNRUxwc1dxRFkzb1JFT1JqWjRmaVNPZnIyK2dzMU53WDVoaEtLME9wQ29USlFPRi82Uy8zM20iLCJtYWMiOiJlYmEyYzQ4Zjg0ODFmZWNmYzM1Zjc3NWNiY2FhMjg3NTJhODhmZTlkZGQ3YmU1MjAyMjE1MTEyMjMyNTc2MzE5IiwidGFnIjoiIn0%3D; simpasar-session=eyJpdiI6IlFOUm5rM01TckluajVTUm1MK2R4WkE9PSIsInZhbHVlIjoiM002bjlua2FnVnY2aXIzbGVOWEEyRGVBWUxBYk81NWZHc1U5alFjTWxLTVc3dDhTTlJCb2x2SkJvNXhGRStxYk13QTZTU3ZKUGp0R1ZKckZaZXNFa0puWGtUMC9acmR6cDh1N3JuSUsveEZjcnc0RmgwVkQ0Y01LNU1LelF3YWgiLCJtYWMiOiI1YWU1NDgxZjY5YWE1ZmI5ZTZjYjhmM2ZmMDhhYmNlNWYzNjRiMDRlNTkyMzNkMDk4NjU4NmE1NGUzNmJlODM4IiwidGFnIjoiIn0%3D

## Route Context

controller: App\Http\Controllers\Admin\ReportController@index
route name: admin.laporan
middleware: web, auth, aktif, role:admin

## Route Parameters

No route parameter data available.

## Database Queries

* mariadb - select * from `users` where `id` = 2 limit 1 (0.52 ms)
* mariadb - select `roles`.*, `model_has_roles`.`model_id` as `pivot_model_id`, `model_has_roles`.`role_id` as `pivot_role_id`, `model_has_roles`.`model_type` as `pivot_model_type` from `roles` inner join `model_has_roles` on `roles`.`id` = `model_has_roles`.`role_id` where `model_has_roles`.`model_id` in (2) and `model_has_roles`.`model_type` = 'App\Models\User' (0.23 ms)
* mariadb - select count(*) as `aggregate` from `facility_reports` where exists (select * from `market_slots` where `facility_reports`.`id_slot` = `market_slots`.`id` and exists (select * from `market_zones` where `market_slots`.`id_zona` = `market_zones`.`id` and `id_pasar` = 1)) (0.21 ms)



//superadmin
# InvalidArgumentException - Internal Server Error

View [default] not found.

PHP 8.5.12
Laravel 13.42.0
127.0.0.1:8000

## Stack Trace

0 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:138
1 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:91
2 - vendor/laravel/framework/src/Illuminate/View/FileViewFinder.php:75
3 - vendor/laravel/framework/src/Illuminate/View/Factory.php:150
4 - vendor/laravel/framework/src/Illuminate/Pagination/LengthAwarePaginator.php:102
5 - vendor/laravel/framework/src/Illuminate/Pagination/LengthAwarePaginator.php:90
6 - resources/views/super/ledger.blade.php:7
7 - vendor/laravel/framework/src/Illuminate/Filesystem/Filesystem.php:127
8 - vendor/laravel/framework/src/Illuminate/Filesystem/Filesystem.php:128
9 - vendor/laravel/framework/src/Illuminate/View/Engines/PhpEngine.php:57
10 - vendor/laravel/framework/src/Illuminate/View/Engines/CompilerEngine.php:76
11 - vendor/laravel/framework/src/Illuminate/View/View.php:208
12 - vendor/laravel/framework/src/Illuminate/View/View.php:191
13 - vendor/laravel/framework/src/Illuminate/View/View.php:160
14 - vendor/laravel/framework/src/Illuminate/Http/Response.php:82
15 - vendor/laravel/framework/src/Illuminate/Http/Response.php:40
16 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:954
17 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:921
18 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
19 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
20 - vendor/spatie/laravel-permission/src/Middleware/RoleMiddleware.php:42
21 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
22 - app/Http/Middleware/PastikanAkunAktif.php:20
23 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
24 - vendor/laravel/framework/src/Illuminate/Routing/Middleware/SubstituteBindings.php:52
25 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
26 - vendor/laravel/framework/src/Illuminate/Auth/Middleware/Authenticate.php:63
27 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
28 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestForgery.php:104
29 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
30 - vendor/laravel/framework/src/Illuminate/View/Middleware/ShareErrorsFromSession.php:48
31 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
32 - vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:120
33 - vendor/laravel/framework/src/Illuminate/Session/Middleware/StartSession.php:63
34 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
35 - vendor/laravel/framework/src/Illuminate/Cookie/Middleware/AddQueuedCookiesToResponse.php:36
36 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
37 - vendor/laravel/framework/src/Illuminate/Cookie/Middleware/EncryptCookies.php:74
38 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
39 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
40 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:834
41 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:813
42 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:777
43 - vendor/laravel/framework/src/Illuminate/Routing/Router.php:766
44 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:200
45 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:180
46 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
47 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/ConvertEmptyStringsToNull.php:31
48 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
49 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TransformsRequest.php:38
50 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/TrimStrings.php:51
51 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
52 - vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePostSize.php:27
53 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
54 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/PreventRequestsDuringMaintenance.php:110
55 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
56 - vendor/laravel/framework/src/Illuminate/Http/Middleware/HandleCors.php:61
57 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
58 - vendor/laravel/framework/src/Illuminate/Http/Middleware/TrustProxies.php:58
59 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
60 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Middleware/InvokeDeferredCallbacks.php:22
61 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
62 - vendor/laravel/framework/src/Illuminate/Http/Middleware/ValidatePathEncoding.php:28
63 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:219
64 - vendor/laravel/framework/src/Illuminate/Pipeline/Pipeline.php:137
65 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:175
66 - vendor/laravel/framework/src/Illuminate/Foundation/Http/Kernel.php:144
67 - vendor/laravel/framework/src/Illuminate/Foundation/Application.php:1228
68 - public/index.php:13
69 - vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php:23


## Request

GET /super/ledger

## Headers

* **host**: 127.0.0.1:8000
* **connection**: keep-alive
* **sec-ch-ua**: "Not-A.Brand";v="99", "Brave";v="157", "Chromium";v="157"
* **sec-ch-ua-mobile**: ?0
* **sec-ch-ua-platform**: "Linux"
* **upgrade-insecure-requests**: 1
* **user-agent**: Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36
* **accept**: text/html,application/xhtml+xml,application/xml;q=0.9,image/jxl,image/avif,image/webp,image/apng,*/*;q=0.8
* **sec-gpc**: 1
* **sec-fetch-site**: same-origin
* **sec-fetch-mode**: navigate
* **sec-fetch-user**: ?1
* **sec-fetch-dest**: document
* **referer**: http://127.0.0.1:8000/super/tarif
* **accept-encoding**: gzip, deflate, br, zstd
* **accept-language**: en-US,en;q=0.9
* **cookie**: auth_token=eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJhdXRoZW50aWNhdGVkIjp0cnVlLCJvaWRjIjpmYWxzZSwic2FtbCI6ZmFsc2UsImlhdCI6MTc5NDg0Mzc0MCwiZXhwIjoxNzk0OTMwMTQwfQ.Ihb0h_3BDixHTHI6ZkMylXP2m0knP51gffoQtXpiMdU; XSRF-TOKEN=eyJpdiI6IkF6c3J4SExRcC9MWFRFOW50aHlETmc9PSIsInZhbHVlIjoiUU5vU2JGTXR2VzlCc3ljYWpTOFhPaUZYVVFiKzZCWG5COHhOcnZvTm5tcWo3cTlGTFR1eDJ6T1NOQUdSQTdURzVVRC85elhIRU5mdjlxV1lxREVYU2tOUUM1ODhPRkpIQW1nT0VSd09SK0dnK0hpSGVUSW1zbUt2SENuL2syblgiLCJtYWMiOiJhMTM0NDQ1MDljYzA0MjliOWJlNmZhMGYwOTY4MTVhNzJkMzcxNjYwODcyMDVkMTgxY2Y2YzQ1NzMyZmE0NDk3IiwidGFnIjoiIn0%3D; simpasar-session=eyJpdiI6InpTSkxvTk5YOHVkUlRHS1czY3JKb1E9PSIsInZhbHVlIjoiUGhBeUxibGU1anJzSUJBMTlFUEQ2MjhJUDNkaVhsaFJsVTBnaGNPK0YxSU1vL3F2YzRXYWJMVjllZXhKbXJjaVBvTmlJL0xMaHhDYi9BN0ZBR3p6UmtGZ0pmMUJDNDNNL1I1d0NRM2FNcFZZdVNsWm4xMGFwdTBKL1JkaEJ0SEkiLCJtYWMiOiJkOGJlMzkwMzI2YTQzYmVhODUxZDJmZTFiNDE2MjdjZjQ0NjU0YzkyZTUyOWI4MDEwYWNiZWVlNDYxZTc5ODkzIiwidGFnIjoiIn0%3D

## Route Context

controller: App\Http\Controllers\Super\LedgerController@index
route name: super.ledger
middleware: web, auth, aktif, role:super_admin

## Route Parameters

No route parameter data available.

## Database Queries

* mariadb - select * from `users` where `id` = 1 limit 1 (0.75 ms)
* mariadb - select `roles`.*, `model_has_roles`.`model_id` as `pivot_model_id`, `model_has_roles`.`role_id` as `pivot_role_id`, `model_has_roles`.`model_type` as `pivot_model_type` from `roles` inner join `model_has_roles` on `roles`.`id` = `model_has_roles`.`role_id` where `model_has_roles`.`model_id` in (1) and `model_has_roles`.`model_type` = 'App\Models\User' (0.32 ms)
* mariadb - select count(*) as `aggregate` from `ledger_entries` (0.19 ms)
* mariadb - select m.nama, SUM(ledger_entries.jumlah) as total from `ledger_entries` inner join `retribution_payments` as `p` on `p`.`id` = `ledger_entries`.`id_pembayaran` inner join `skrd_documents` as `s` on `s`.`id` = `p`.`id_skrd` inner join `markets` as `m` on `m`.`id` = `s`.`id_pasar` where `ledger_entries`.`jenis_entri` = 'kredit' group by `m`.`id`, `m`.`nama` (0.26 ms)
