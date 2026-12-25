<?php

/**
 * VIN CMS Content Management System
 * @version 1.x
 * @author TMS Holdings <contact@tms.vn>
 * @copyright (C) 2026-2036 TMS Holdings. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/vincmscom The VinCMS GitHub project
 */

if (!defined('NV_ADMIN')) {
    exit('Stop!!!');
}

/*
 * Sample data: 4 categories, 1 group, 12 albums, 60 illustrations (sample folder)
 */
$sample_custom_title = 'Photo albums';

// [tên, mô tả, icon, bố cục]
$sample_cats = [
    ['Events & Seminars', 'Conferences, seminars and ceremonies.', 'fa-solid fa-calendar-days', ''],
    ['Activities', 'Sports, music and community work.', 'fa-solid fa-person-running', 'list'],
    ['Facilities', 'Grounds, library and labs.', 'fa-solid fa-building', ''],
    ['Partnerships', 'Signings, visits and partner meetings.', 'fa-solid fa-handshake', '']
];

$sample_group = ['Featured', 'Albums worth seeing'];

// [chuyên mục, tên album, mô tả, tác giả, số ngày trước, lượt xem, nổi bật, [[chú thích ảnh, phân mục], ...]]
$sample_albums = [
    [0, 'Digital Transformation Seminar 2026',
        'Highlights of the seminar: talks, panel discussion and certificates for speakers.',
        'Communications', 3, 1520, true, [
            ['Opening session', 'Opening'],
            ['Presenting the figures', 'Talks'],
            ['Round table discussion', 'Talks'],
            ['Certificates for speakers', 'Closing'],
            ['Questions and answers', 'Closing']
        ]],
    [0, 'Annual Customer Conference',
        'Meeting, listening to and thanking the customers who stayed with us this year.',
        'Sales team', 12, 864, false, [
            ['Welcome and first talks', ''],
            ['Plans for the new year', ''],
            ['Group discussion', ''],
            ['Product try-out', ''],
            ['Thanking loyal customers', '']
        ]],
    [0, 'Year-end Awards Ceremony',
        'Recognising outstanding teams and people, followed by performances.',
        'Office', 26, 2105, true, [
            ['Honouring outstanding teams', 'Awards'],
            ['Certificates for individuals', 'Awards'],
            ['Welcome performance', 'Show'],
            ['Year in review', 'Review'],
            ['Group photo', 'Awards']
        ]],
    [1, 'Summer Sports Festival',
        'A day of relay races, team games and prizes.',
        'Trade union', 5, 1347, true, [
            ['Warming up', ''],
            ['Team relay', ''],
            ['Sprint to the finish', ''],
            ['Overall prizes', ''],
            ['Cheering on the field', '']
        ]],
    [1, 'Tree Planting Day',
        'Planting trees, cleaning the grounds and sharing a greener way of living.',
        'Youth union', 17, 952, false, [
            ['Setting out to plant', ''],
            ['Caring for the new trees', ''],
            ['The grounds', ''],
            ['Teams at work', ''],
            ['The finished garden', '']
        ]],
    [1, 'Team Music Night',
        'An evening of performances by colleagues from every department.',
        'Communications', 34, 1886, true, [
            ['Opening act', ''],
            ['Group singing', ''],
            ['Gifts for the performers', ''],
            ['Dance number', ''],
            ['Closing chorus', '']
        ]],
    [2, 'Campus and Headquarters',
        'A tour of the grounds, library and working rooms.',
        'Administration', 48, 2410, true, [
            ['Main building', 'Outside'],
            ['Campus walkway', 'Outside'],
            ['Reading corner', 'Inside'],
            ['Computer room', 'Inside'],
            ['Morning view', 'Outside']
        ]],
    [2, 'Library and Reading Space',
        'A quiet place to read, research and work in groups.',
        'Library', 62, 731, false, [
            ['General bookshelves', ''],
            ['Reading hour', ''],
            ['Discussion room', ''],
            ['Reference area', ''],
            ['The library from outside', '']
        ]],
    [2, 'Computer Labs',
        'Computers and practice rooms for study and training.',
        'Technology centre', 75, 689, false, [
            ['Lab 1', ''],
            ['Lab 2', ''],
            ['Planning the training', ''],
            ['Practice session', ''],
            ['Technical library', '']
        ]],
    [3, 'Strategic Partnership Signing',
        'Signing an agreement that opens long-term joint programmes.',
        'External relations', 8, 1104, true, [
            ['Signing ceremony', 'Signing'],
            ['Both sides sign', 'Signing'],
            ['Exchange and handshake', 'Signing'],
            ['Witnesses', 'Signing'],
            ['Talks after signing', 'Networking']
        ]],
    [3, 'International Delegation Visit',
        'Guests visit, meet our team and explore ways to work together.',
        'External relations', 21, 547, false, [
            ['Welcome at the lobby', ''],
            ['Cooperation meeting', ''],
            ['Campus tour', ''],
            ['Souvenir photo', ''],
            ['About our organisation', '']
        ]],
    [3, 'Partner Networking Programme',
        'Strengthening ties and sharing experience with partners.',
        'External relations', 90, 1278, false, [
            ['First meeting', ''],
            ['Sharing experience', ''],
            ['Memorandum signing', ''],
            ['Exchange of gifts', ''],
            ['To a lasting partnership', '']
        ]]
];

$sample_config = [
    'banner_title' => 'Photo Albums & Events',
    'banner_intro' => 'Memorable moments from our activities and events.'
];

require NV_ROOTDIR . '/modules/' . $module_file . '/sample/install.php';
