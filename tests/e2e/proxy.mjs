// Tiny prefix-stripping reverse proxy, like the production Caddy edge:
//   node proxy.mjs 8081 /demo/orizin-gamestores http://127.0.0.1:8080
// Requests to /demo/orizin-gamestores/x are forwarded to the app as /x.
import http from 'node:http';

const [port = '8081', prefix = '/demo/orizin-gamestores', target = 'http://127.0.0.1:8080'] = process.argv.slice(2);
const up = new URL(target);

http.createServer((req, res) => {
  if (req.url !== prefix && !req.url.startsWith(prefix + '/')) {
    res.writeHead(404, { 'content-type': 'text/plain' });
    return res.end('not under prefix');
  }
  const path = req.url.slice(prefix.length) || '/';
  const fwd = http.request({
    host: up.hostname, port: up.port, path, method: req.method,
    headers: { ...req.headers, host: up.host, 'x-forwarded-prefix': prefix },
  }, (r) => { res.writeHead(r.statusCode, r.headers); r.pipe(res); });
  fwd.on('error', (e) => { res.writeHead(502); res.end(String(e)); });
  req.pipe(fwd);
}).listen(Number(port), '127.0.0.1', () => console.log(`proxy :${port}${prefix} -> ${target}`));
