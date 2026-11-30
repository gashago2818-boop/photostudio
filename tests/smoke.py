"""Run against a disposable, freshly seeded studio database (see README)."""
from concurrent.futures import ThreadPoolExecutor
import os
import re
from uuid import uuid4
import requests

base = os.environ.get('STUDIO_URL', 'http://127.0.0.1:8000').rstrip('/') + '/'

def token(response):
    return re.search(r'name="csrf" value="([^"]+)"', response.text)[1]

def visitor():
    client = requests.Session()
    page = client.get(base + 'schedule.php')
    assert page.ok and 'Расписание съёмок' in page.text
    selected = re.search(r'book.php\?lesson=(\d+)', page.text)[1]
    login = client.get(base + 'book.php?lesson=' + selected)
    assert login.url.endswith('login.php')
    fields = dict(csrf=token(login), name='Участник', email=uuid4().hex+'@example.org',
                  phone='+7 900 000-00-00', password='training123', password2='training123')
    result = client.post(base+'register.php', data=fields)
    assert result.url.endswith('book.php?lesson='+selected) and 'selected' in result.text
    return client, selected, token(result)

clients = [visitor(), visitor()]
assert clients[0][1] == clients[1][1]
def book(info):
    client, lesson, csrf = info
    return client.post(base+'book.php',data=dict(lesson=lesson,csrf=csrf))
with ThreadPoolExecutor(max_workers=2) as pool:
    results = list(pool.map(book,clients))
assert sum(r.url.endswith('cabinet.php') for r in results) == 1
assert sum('уже занято' in r.text for r in results) == 1
client, lesson, csrf = clients[0]
assert f'book.php?lesson={lesson}"' not in client.get(base+'schedule.php').text
assert client.get(base+'admin.php').status_code == 403
assert client.post(base+'cart.php',data=dict(action='add',id=1)).status_code == 403
assert client.post(base+'cart.php',data=dict(action='add',id='1xyz',csrf=csrf)).status_code == 400
assert client.post(base+'cart.php',data=dict(action='add',id=1,csrf=csrf)).ok
assert 'Фоторамка' in client.get(base+'cart.php').text
assert client.get(base+'logout.php').status_code == 405
assert client.post(base+'logout.php',data=dict(csrf=csrf)).ok
assert client.get(base+'cabinet.php').url.endswith('login.php')
assert client.get(base+'sql/database.sql').status_code == 404
assert client.get(base+'schedule.php?day=8').status_code == 400
assert 'условиям нет' in client.get(base+'schedule.php?section=999999&fragment=1').text
assert 'Таблица XSLT' in client.get(base+'xml.php').text
for page in ['index','services','about','news','shop','login','register']:
    response = client.get(base+page+'.php')
    assert response.ok and '<meta name="description"' in response.text, page
print('OK: registration, booking race, access, forms, catalog, filters, XML, public pages')
