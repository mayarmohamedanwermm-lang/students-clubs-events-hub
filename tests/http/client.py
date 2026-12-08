import http.cookiejar
import os
import re
import urllib.error
import urllib.parse
import urllib.request

BASE = os.environ.get('CC_TEST_URL', 'http://127.0.0.1:8765/')
assert BASE == 'http://127.0.0.1:8765/', 'Use only the isolated test server'
PASSWORD = 'ExampleTest123!'

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, req, fp, code, msg, headers, newurl):
        return None

class Client:
    def __init__(self):
        self.opener = urllib.request.build_opener(NoRedirect(), urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))

    def request(self, path, data=None, status=200, location=None):
        encoded = None if data is None else urllib.parse.urlencode(data).encode()
        try:
            response = self.opener.open(BASE + path, encoded, timeout=15)
        except urllib.error.HTTPError as exc:
            response = exc
        with response:
            body = response.read().decode('utf-8', errors='replace')
            assert response.code == status, (path, response.code, status, body[:500])
            if location is not None:
                assert response.headers.get('Location') == location, (path, response.headers.get('Location'), location)
            return body

    def token(self, page='events.php'):
        body = self.request(page)
        match = re.search(r'name="csrf_token"\s+value="([a-f0-9]+)"', body)
        assert match, f'No CSRF token on {page}'
        return match.group(1)

    def post(self, path, data, token_page='events.php', status=302, location=None):
        return self.request(path, dict(data, csrf_token=self.token(token_page)), status, location)

    def login(self, email, password=PASSWORD):
        self.post('login.php', {'email': email, 'password': password}, 'login.php', location='dashboard.php')
        assert email in self.request('dashboard.php')
        return self

    def register_event(self, event):
        # club listing always has a CSRF token for an authenticated user
        self.post('event_register.php', {'event_id': event}, 'clubs.php', location='events.php')
        return self.request('events.php')

    def cancel(self, event):
        self.post('event_cancel.php', {'event_id': event}, 'clubs.php', location='dashboard.php')
        return self.request('dashboard.php')

    def status(self, event, expected):
        body = self.request(f'event_details.php?id={event}')
        assert expected in body, (event, expected)
        return body

def student(number):
    return Client().login(f'student{number}@example.test')

def db_status(event, number):
    import json
    import pathlib
    import subprocess
    script = pathlib.Path(__file__).with_name('inspect-db.php')
    return json.loads(subprocess.check_output(['php', str(script), str(event), f'student{number}@example.test'], text=True))
