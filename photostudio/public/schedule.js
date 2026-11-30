const filters = $('#filters');
const results = $('#results');
let pending;
function refresh(event) {
    event.preventDefault();
    if (pending) pending.abort();
    results.text('Загружаем расписание…');
    pending = $.get('schedule.php', filters.serialize() + '&fragment=1')
        .done(html => results.html(html))
        .fail((response, status) => {
            if (status !== 'abort') results.text('Не удалось загрузить расписание. Нажмите «Применить», чтобы повторить.');
        });
}
filters.on('change submit', refresh);
$('#reset').on('click', event => {
    filters.find('select').val('');
    refresh(event);
});
