import subprocess,time,urllib.request,urllib.error,urllib.parse,http.cookiejar,os,sys
from pathlib import Path
root=Path(__file__).resolve().parents[2]
app=root/'lab10_php_oop'
php=os.environ.get('PHP_BIN', r'C:\xampp\php\php.exe' if os.name=='nt' else 'php')
proc=subprocess.Popen([php,'-S','127.0.0.1:18761','-t',str(root),str(app/'tests'/'router_http.php')],stderr=subprocess.DEVNULL,stdout=subprocess.DEVNULL)
base='http://127.0.0.1:18761/lab10_php_oop/'
jar=http.cookiejar.CookieJar();opener=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar),urllib.request.HTTPRedirectHandler())
class NoRedirect(urllib.request.HTTPRedirectHandler):
 def redirect_request(self,req,fp,code,msg,headers,newurl): return None
opener=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(jar),NoRedirect())
results=[]
def test(name,path,expect_status,contains=None,method='GET',data=None):
 req=urllib.request.Request(base+path,data=(urllib.parse.urlencode(data).encode() if data is not None else None),method=method)
 try: res=opener.open(req);status=res.status; body=res.read().decode(errors='replace'); location=res.headers.get('Location','')
 except urllib.error.HTTPError as e: status=e.code;body=e.read().decode(errors='replace');location=e.headers.get('Location','')
 ok=status==expect_status and (contains is None or contains in (body+location))
 results.append((name,ok,status,contains))
 return ok
try:
 time.sleep(.6)
 test('Halaman registrasi', 'auth/register',200,'Registrasi Pengguna')
 test('Halaman login', 'auth/login',200,'Login Pengguna')
 test('Password pendek ditolak', 'auth/register',200,'Password minimal 8 karakter.', 'POST', {'nama':'Uji','email':'uji@example.test','password':'123','konfirmasi':'123'})
 test('Email tidak valid ditolak','auth/register',200,'Nama dan email yang valid wajib diisi.', 'POST',{'nama':'Uji','email':'invalid','password':'Password123','konfirmasi':'Password123'})
 test('Password konfirmasi tidak sama','auth/register',200,'Konfirmasi password tidak sama.', 'POST',{'nama':'Uji','email':'uji@example.test','password':'Password123','konfirmasi':'Password567'})
 test('Dashboard anonim redirect login','dashboard/index',302,'/auth/login')
 test('Profil anonim redirect login','profil/index',302,'/auth/login')
 test('Tambah artikel anonim redirect login','artikel/tambah',302,'/auth/login')
 test('Hapus barang anonim redirect login','barang/hapus',302,'/auth/login')
 test('Route tidak dikenal 404','invalid-route',404,'404')
 test('File module tidak dapat diakses langsung','module/dashboard/index.php',403,'403')
 test('File konfigurasi tidak dapat diakses langsung','config.php',403,'403')
 test('Session uji user disiapkan','__test_session_user',200,'SIMULATED SESSION')
 test('Dashboard session user terbuka','dashboard/index',200,'Tester')
 test('Profil session user terbuka','profil/index',200,'test@example.test')
 test('User ditolak route admin 403','admin/kelola',403,'403')
 test('Session uji admin disiapkan','__test_session_admin',200,'SIMULATED SESSION')
 test('Admin membuka halaman admin','admin/kelola',200,'Kelola Admin')
 test('Logout mengalihkan ke login','auth/logout',302,'/auth/login')
 test('Dashboard setelah logout redirect','dashboard/index',302,'/auth/login')
finally:proc.terminate();proc.wait(timeout=4)
for name,ok,status,contains in results:print(f'{"LULUS" if ok else "GAGAL"} | HTTP {status} | {name}')
print('TOTAL',sum(x[1] for x in results),'/',len(results))
(app/'tests'/'hasil_http_test_terbaru.txt').write_text('\n'.join(f'{"LULUS" if ok else "GAGAL"} | HTTP {status} | {name}' for name,ok,status,_ in results)+f'\nTOTAL {sum(x[1] for x in results)}/{len(results)}\n',encoding='utf-8')
if any(not x[1] for x in results):raise SystemExit(1)
