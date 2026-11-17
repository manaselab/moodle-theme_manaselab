<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Strings for the Manas E-Lab theme.
 *
 * Draft translation, pending validation by a native reviewer.
 *
 * footer_funding and footer_disclaimer stay in English on purpose: the wording
 * of the funding body is only published in English.
 *
 * @package    theme_manaselab
 * @copyright  2026 3iPunt (contacte@tresipunt.com)
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['accessibility_url'] = 'URL заявления о доступности';
$string['accessibility_url_desc'] = 'Страница с заявлением о доступности сайта, ссылка на которую стоит в подвале главной страницы. Оставьте пустым, чтобы скрыть ссылку.';
// Accessibility, 1.2.0: draft translation, pending review.
$string['booking_search_label'] = 'Поиск по каталогу';
$string['card_call_action'] = 'Читать конкурс';
$string['card_call_action_name'] = 'Читать конкурс: {$a}';
$string['card_call_closes'] = 'Закрывается {$a}';
$string['card_call_opens'] = 'Открывается {$a}';
$string['card_course_field'] = '{$a->name}: {$a->value}';
$string['card_project_action'] = 'Открыть проект';
$string['card_project_action_name'] = 'Открыть проект: {$a}';
$string['card_space_action'] = 'Открыть пространство';
$string['card_space_action_name'] = 'Открыть пространство: {$a}';
$string['card_space_languages'] = 'Языки:';
$string['card_space_unit'] = 'Разделов: 1';
$string['card_space_units'] = 'Разделов: {$a}';
$string['choosereadme'] = 'Manas E-Lab — дочерняя тема Boost для центра предпринимательства Manas E-Lab. Она применяет визуальную систему платформы и добавляет собственные макеты главной страницы, входа и личного кабинета.';
$string['configtitle'] = 'Manas E-Lab';
$string['contact_email'] = 'Адрес электронной почты для связи';
$string['contact_email_desc'] = 'Адрес, на который институциональный подвал предлагает написать. Оставьте пустым, чтобы убрать строку контакта из подвала.';
$string['contact_url'] = 'URL страницы контактов';
$string['contact_url_desc'] = 'Страница контактов, ссылка на которую стоит в подвале главной страницы. Если оставить пустым, ссылка ведёт на адрес электронной почты для связи.';
$string['dashboard_booking_cmid'] = 'Активность бронирования лаборатории';
$string['dashboard_booking_cmid_desc'] = 'Идентификатор модуля курса активности «Бронирование», в которой находится оборудование лаборатории. Личный кабинет читает из неё бронирования и не показывает разделы бронирований, пока значение равно нулю. Это id из адреса активности.';
$string['dashboard_booking_places'] = 'Мест: {$a}';
$string['dashboard_bookings_action'] = 'Все мои бронирования';
$string['dashboard_bookings_empty_text'] = 'Бронирования появятся здесь, когда вы зарезервируете оборудование лаборатории.';
$string['dashboard_bookings_empty_title'] = 'Бронирований пока нет';
$string['dashboard_bookings_title'] = 'Ваши бронирования';
$string['dashboard_greeting'] = 'С возвращением, {$a}';
$string['dashboard_management_action'] = 'Открыть управление пространствами';
$string['dashboard_management_text'] = 'Оборудование, календари и бронирования всех участников в одном месте.';
$string['dashboard_management_title'] = 'Управление пространствами';
$string['dashboard_mentored_empty_text'] = 'Проекты, которые вы сопровождаете, появятся здесь, когда хаб их вам назначит.';
$string['dashboard_mentored_empty_title'] = 'Пока нет проектов';
$string['dashboard_mentored_title'] = 'Проекты, которые вы сопровождаете';
$string['dashboard_nextstep_action'] = 'Перейти к «{$a}»';
$string['dashboard_nextstep_eyebrow'] = 'Ваш следующий шаг';
$string['dashboard_phase_current'] = 'В процессе';
$string['dashboard_phase_done'] = 'Выполнено';
$string['dashboard_phase_stage1_idea'] = 'Идея';
$string['dashboard_phase_stage2_validation'] = 'Валидация';
$string['dashboard_phase_stage3_mvp'] = 'Прототип / MVP';
$string['dashboard_phase_stage4_traction'] = 'Тяга / пилот';
$string['dashboard_phase_stage5_consolidation'] = 'Консолидация';
$string['dashboard_phase_todo'] = 'Не начато';
$string['dashboard_phases_label'] = 'Этапы проекта';
$string['dashboard_programme_action_completed'] = 'Открыть';
$string['dashboard_programme_action_completed_name'] = 'Открыть {$a}';
$string['dashboard_programme_action_open'] = 'Продолжить';
$string['dashboard_programme_action_open_name'] = 'Продолжить {$a}';
$string['dashboard_programme_action_request'] = 'Запросить доступ';
$string['dashboard_programme_action_request_name'] = 'Запросить доступ к {$a}';
$string['dashboard_programme_status_completed'] = 'Завершено';
$string['dashboard_programme_status_open'] = 'В процессе';
$string['dashboard_programme_status_request'] = 'Доступ по заявке, которую одобряет команда E-Lab';
$string['dashboard_programmes_all'] = 'Все мои программы';
$string['dashboard_programmes_title'] = 'Мои программы';
$string['dashboard_projects_title'] = 'Мои проекты';
$string['dashboard_reviews_action'] = 'Проверить';
$string['dashboard_reviews_count'] = 'Работ: {$a}';
$string['dashboard_reviews_due'] = 'Срок: {$a}';
$string['dashboard_reviews_empty_title'] = 'Проверять нечего';
$string['dashboard_reviews_manager_empty_text'] = 'Работы из пространств, которыми вы управляете, появятся здесь.';
$string['dashboard_reviews_manager_title'] = 'Задания на проверку';
$string['dashboard_reviews_mentor_empty_text'] = 'Работы команд, которые вы сопровождаете, появятся здесь.';
$string['dashboard_reviews_mentor_title'] = 'Предстоящие задачи';
$string['dashboard_role_mentor'] = 'Наставник';
$string['dashboard_role_owner'] = 'Ответственный';
$string['dashboard_route_calls_action'] = 'Конкурсы';
$string['dashboard_route_calls_label'] = 'Конкурсы';
$string['dashboard_route_calls_text'] = 'Прочитайте, что открыто, и подайте заявку.';
$string['dashboard_route_calls_title'] = 'Изучите открытые конкурсы';
$string['dashboard_route_community_action'] = 'Сообщество';
$string['dashboard_route_community_label'] = 'Сообщество';
$string['dashboard_route_community_text'] = 'Студенты и наставники хаба встречаются в кампусе.';
$string['dashboard_route_community_title'] = 'Познакомьтесь с сообществом';
$string['dashboard_route_learning_action'] = 'Пространства';
$string['dashboard_route_learning_label'] = 'Обучение';
$string['dashboard_route_learning_text'] = 'Обучение в своём темпе: идеи, прототипы и презентация. Конкурс не нужен.';
$string['dashboard_route_learning_title'] = 'Присоединитесь к учебному пространству';
$string['dashboard_space_progress'] = 'Выполнено {$a}%';
$string['dashboard_spaces_empty_action'] = 'Смотреть учебные пространства';
$string['dashboard_spaces_empty_text'] = 'Учебные пространства появятся здесь, когда вы присоединитесь к одному из них. Они открыты для всех, у кого есть учётная запись.';
$string['dashboard_spaces_empty_title'] = 'Учебных пространств пока нет';
$string['dashboard_spaces_title'] = 'Мои пространства';
$string['dashboard_start_text'] = 'Вы пока не участвуете в программе и не присоединились ни к одному учебному пространству. Выберите один из трёх путей ниже.';
$string['dashboard_start_title'] = 'Начните здесь';
$string['dashboard_subtitle_empty'] = 'Ваша учётная запись готова. Три вещи, которые можно сделать прямо сейчас.';
$string['dashboard_subtitle_manager'] = 'То, что ждёт вашего решения.';
$string['dashboard_subtitle_mentor'] = 'Проекты, которые вы сопровождаете, и то, что ждёт вашей проверки.';
$string['dashboard_subtitle_project'] = 'Что ждёт вас сегодня и что будет дальше.';
$string['dashboard_subtitle_training'] = 'Ваши учебные пространства и что будет дальше.';
$string['dashboard_today_empty_text'] = 'Бронирования лаборатории на сегодня появятся здесь.';
$string['dashboard_today_empty_title'] = 'Сегодня бронирований нет';
$string['dashboard_today_lead'] = '{$a} · все бронирования лаборатории за этот день.';
$string['dashboard_today_title'] = 'Сегодня в лаборатории';
$string['dashboardsettings'] = 'Личный кабинет';
$string['drawer_bookings_action'] = 'Все мои бронирования';
$string['drawer_bookings_empty_text'] = 'Бронирования появятся здесь, когда вы зарезервируете оборудование лаборатории.';
$string['drawer_bookings_empty_title'] = 'Бронирований нет';
$string['drawer_bookings_title'] = 'Мои бронирования';
$string['drawer_calls_title'] = 'Открытые конкурсы';
$string['drawer_mentors_action'] = 'Написать сообщение';
$string['drawer_mentors_empty_text'] = 'Наставник назначается, когда ваша команда регистрирует проект. До этого отвечает по почте команда хаба.';
$string['drawer_mentors_empty_title'] = 'Наставник пока не назначен';
$string['drawer_mentors_title'] = 'Мои наставники';
$string['euemblem'] = 'Эмблема Европейского союза';
$string['euemblem_desc'] = 'Эмблема, которая показывается в подвале каждой страницы. Загрузите негативный файл (белый текст), предоставленный консорциумом: поверхность подвала тёмная, а эмблему никогда не перекрашивают, не обрезают и не фильтруют. Пока файл не загружен, в подвале выводится только текст с номером гранта и оговоркой.';
$string['footer_accessibility'] = 'Заявление о доступности';
$string['footer_contact'] = 'Контакты';
$string['footer_disclaimer'] = 'Funded by the European Union. Views and opinions expressed are however those of the author(s) only and do not necessarily reflect those of the European Union or the European Education and Culture Executive Agency (EACEA). Neither the European Union nor EACEA can be held responsible for them.';
$string['footer_emblem_alt'] = 'При софинансировании Европейского союза';
$string['footer_follow'] = 'Следите за проектом';
$string['footer_funding'] = 'This project has received funding from the European Education and Culture Executive Agency Erasmus+ Programme under Grant Agreement no {$a}.';
$string['footer_grant'] = 'Номер грантового соглашения {$a}, MANAS E-LAB';
$string['footer_heading'] = 'Финансирование и институциональная информация';
$string['footer_legal'] = 'Manas E-Lab · Erasmus+ CBHE · Кыргызско-Турецкий университет «Манас» · Работает на Moodle';
$string['footer_legal_label'] = 'Правовая информация';
$string['footer_platform'] = 'Платформа';
$string['footer_privacy'] = 'Конфиденциальность';
$string['footer_tagline'] = 'Предпринимательство, инновации и устойчивое развитие в Кыргызско-Турецком университете «Манас».';
$string['footerlogo'] = 'Логотип в подвале главной страницы';
$string['footerlogo_desc'] = 'Логотип, который показывается в подвале главной страницы на белой панели. Если оставить пустым, подвал не показывает логотип.';
$string['footersettings'] = 'Институциональный подвал';
$string['frontpage_call_limit'] = 'Конкурсы на главной странице';
$string['frontpage_call_limit_desc'] = 'Сколько конкурсов показывает блок открытых конкурсов. Остальные доступны по ссылке на раздел конкурсов, которая появляется, только если у этого раздела задан адрес на вкладке «Подвал главной страницы».';
$string['frontpage_call_states'] = 'Состояния конкурсов на главной странице';
$string['frontpage_call_states_desc'] = 'Состояния, в которых должен быть конкурс, чтобы попасть на главную страницу; через запятую, в том порядке, в котором блок их группирует. Допустимые состояния: {$a}. Оставьте пустым, чтобы вернуться к open,soon,closed.';
$string['frontpage_calls_action'] = 'Все конкурсы';
$string['frontpage_calls_description'] = 'Заявки открыты для студентов и выпускников университета Манас. Чтобы прочитать конкурс, учётная запись не нужна.';
$string['frontpage_calls_empty_text'] = 'Следующие мы опубликуем здесь.';
$string['frontpage_calls_empty_title'] = 'Открытых конкурсов пока нет';
$string['frontpage_calls_title'] = 'Открытые конкурсы';
$string['frontpage_heading'] = 'Что предлагает платформа';
$string['frontpage_project_limit'] = 'Проекты на главной странице';
$string['frontpage_project_limit_desc'] = 'Сколько проектов показывает блок «Витрина проектов», упорядоченных по алфавиту. Проект сверх этого числа просто не показывается: ссылки на остальные блок не предлагает.';
$string['frontpage_projects_description'] = 'Узнайте, какие проекты студенты и выпускники создают прямо сейчас, с указанием отрасли и текущего этапа.';
$string['frontpage_projects_empty_text'] = 'Команды публикуют здесь свой проект, когда присоединяются к программе.';
$string['frontpage_projects_empty_title'] = 'Проектов пока нет';
$string['frontpage_projects_title'] = 'Витрина проектов';
$string['frontpage_space_limit'] = 'Учебные пространства на главной странице';
$string['frontpage_space_limit_desc'] = 'Сколько пространств показывает блок «Учебные пространства», упорядоченных по алфавиту. Пространство сверх этого числа просто не показывается: ссылки на остальные блок не предлагает.';
$string['frontpage_spaces_description'] = 'Открыты для всех, у кого есть учётная запись. Можно начать пространство, не участвуя в конкурсе.';
$string['frontpage_spaces_empty_text'] = 'Первые пространства откроются вместе с программой. Мы опубликуем их здесь.';
$string['frontpage_spaces_empty_title'] = 'Учебных пространств пока нет';
$string['frontpage_spaces_title'] = 'Учебные пространства';
$string['frontpagefootersettings'] = 'Подвал главной страницы';
$string['frontpagesettings'] = 'Главная страница';
$string['login_backtosite'] = 'Вернуться на публичный сайт';
$string['login_context_forgot_action'] = 'Вернуться ко входу';
$string['login_context_forgot_text'] = 'Вернитесь к форме входа и попробуйте снова. Если срок действия ссылки для нового пароля истёк, запросите её ещё раз.';
$string['login_context_forgot_title'] = 'Вспомнили пароль?';
$string['login_context_index_action'] = 'Создать учётную запись';
$string['login_context_index_text'] = 'Регистрация открыта для всех. Учётная запись позволяет присоединиться к учебному пространству, подать заявку на конкурс и забронировать Makerspace.';
$string['login_context_index_title'] = 'Ещё нет учётной записи?';
$string['login_context_signup_action'] = 'Войти';
$string['login_context_signup_text'] = 'Войдите с уже имеющейся учётной записью. Если вы только что зарегистрировались, сначала подтвердите адрес электронной почты.';
$string['login_context_signup_title'] = 'Уже есть учётная запись?';
$string['login_intro_forgot_text'] = 'Введите адрес, с которым вы регистрировались. На него придёт ссылка для установки нового пароля.';
$string['login_intro_forgot_title'] = 'Сброс пароля';
$string['login_intro_signup_text'] = 'Регистрация открыта. Перед первым входом вы подтверждаете адрес электронной почты.';
$string['login_intro_signup_title'] = 'Создайте учётную запись';
$string['nav_booking'] = 'Бронирование пространств';
$string['nav_booking_url'] = 'URL бронирования пространств';
$string['nav_booking_url_desc'] = 'Куда ведёт ссылка «Бронирование пространств» в колонке «Платформа» подвала главной страницы, обычно — элемент бронирования Manas Makers Lab. Оставьте пустым, чтобы скрыть ссылку.';
$string['nav_calls'] = 'Конкурсы';
$string['nav_calls_url'] = 'URL конкурсов';
$string['nav_calls_url_desc'] = 'Куда ведёт ссылка «Конкурсы» в колонке «Платформа» подвала главной страницы. Оставьте пустым, чтобы скрыть ссылку.';
$string['nav_community'] = 'Сообщество';
$string['nav_community_url'] = 'URL сообщества';
$string['nav_community_url_desc'] = 'Куда ведёт ссылка «Сообщество» в колонке «Платформа» подвала главной страницы. Оставьте пустым, чтобы скрыть ссылку.';
$string['nav_training'] = 'Обучение';
$string['nav_training_url'] = 'URL обучения';
$string['nav_training_url_desc'] = 'Куда ведёт ссылка «Обучение» в колонке «Платформа» подвала главной страницы. Оставьте пустым, чтобы скрыть ссылку.';
$string['pluginname'] = 'Manas E-Lab';
$string['privacy:metadata'] = 'Тема Manas E-Lab не хранит никаких персональных данных пользователей.';
$string['privacy_url'] = 'URL политики конфиденциальности';
$string['privacy_url_desc'] = 'Страница с политикой конфиденциальности сайта, ссылка на которую стоит в подвале главной страницы. Оставьте пустым, чтобы скрыть ссылку.';
// Project header: draft translation, pending review.
$string['projectheader_edit'] = 'Редактировать мой проект'; // Draft, 1.2.0.
$string['projectheader_eyebrow'] = 'Пространство проекта';
$string['projectheader_mentors'] = 'Наставники';
$string['projectheader_mentors_empty'] = 'Наставник пока не назначен. Команда хаба назначит его после регистрации проекта.';
$string['projectheader_nextstep_none'] = 'Сейчас вас ничего не ждёт.';
$string['projectheader_progress'] = 'Ваш прогресс';
$string['projectheader_sector'] = 'Сектор';
$string['projectheader_stage'] = 'Этап';
$string['projectheader_stage_empty'] = 'Этап пока не указан';
$string['projectheader_team'] = 'Команда';
$string['projectheader_team_all'] = 'Вся команда';
$string['projectheader_team_empty'] = 'В команде пока никого нет.';
$string['region-manaselab-about'] = 'Главная страница: что такое Manas E-Lab';
$string['region-manaselab-hero'] = 'Главная страница: баннер';
$string['region-manaselab-news'] = 'Главная страница: этот месяц и новости';
$string['sector_agrifood'] = 'Агропищевой сектор';
$string['sector_creative'] = 'Креативные индустрии';
$string['sector_education'] = 'Образование и обучение';
$string['sector_energy'] = 'Энергетика и экология';
$string['sector_fintech'] = 'Финансы и финтех';
$string['sector_health'] = 'Здоровье и благополучие';
$string['sector_ict'] = 'ИТ, ПО и ИИ';
$string['sector_industry'] = 'Промышленность и производство';
$string['sector_logistics'] = 'Транспорт и логистика';
$string['sector_other'] = 'Другое';
$string['sector_retail'] = 'Торговля и ритейл';
$string['sector_socialimpact'] = 'Социальное воздействие';
$string['sector_tourism'] = 'Туризм и наследие';
$string['social_facebook'] = 'Facebook';
$string['social_instagram'] = 'Instagram';
$string['social_linkedin'] = 'LinkedIn';
$string['social_url_desc'] = 'Адрес профиля проекта в {$a}, ссылка на который стоит в подвале главной страницы. Оставьте пустым, чтобы скрыть ссылку.';
$string['social_youtube'] = 'YouTube';
// Space types: draft translation, pending review.
$string['spacetype_call'] = 'Конкурс';
$string['spacetype_community'] = 'Сообщество';
$string['spacetype_event'] = 'Мероприятие';
$string['spacetype_mentoring'] = 'Наставничество';
$string['spacetype_project'] = 'Проект';
$string['spacetype_training'] = 'Обучение';
$string['state_call_archived'] = 'В архиве';
$string['state_call_closed'] = 'Закрыт';
$string['state_call_draft'] = 'Черновик';
$string['state_call_open'] = 'Открыт';
$string['state_call_resolved'] = 'Итоги подведены';
$string['state_call_soon'] = 'Скоро';
$string['state_equipment_available'] = 'Доступно';
$string['state_equipment_blocked'] = 'Заблокировано из-за мероприятия';
$string['state_equipment_booked'] = 'Забронировано';
$string['state_equipment_maintenance'] = 'На обслуживании';
$string['state_health_justcreated'] = 'Только создан';
$string['state_health_ontrack'] = 'Идёт по плану';
$string['state_health_waitingreview'] = 'Ожидает вашей проверки';
$string['state_project_stage1_idea'] = 'Этап 1 · Идея';
$string['state_project_stage2_validation'] = 'Этап 2 · Валидация';
$string['state_project_stage3_mvp'] = 'Этап 3 · Прототип / MVP';
$string['state_project_stage4_traction'] = 'Этап 4 · Рост / пилот';
$string['state_project_stage5_consolidation'] = 'Этап 5 · Консолидация';
$string['state_task_confirmed'] = 'Подтверждено';
$string['state_task_scheduled'] = 'Запланировано';
$string['state_task_toreview'] = 'На проверку';
