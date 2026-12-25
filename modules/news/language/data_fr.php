<?php

/**
 * VinCMS - Module tin tức: dữ liệu mẫu
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_ADMIN')) {
    exit('Stop!!!');
}

require_once NV_ROOTDIR . '/modules/' . $module_file . '/global.functions.php';

$_prefix = $db_config['prefix'] . '_' . $lang . '_' . $module_data;

$sth = $db->prepare('INSERT INTO ' . $_prefix . '_cat (catid, title, alias, weight) VALUES (?, ?, ?, ?)');
$sth->execute([1, 'Actualités', 'Actualites', 1]);
$sth->execute([2, 'Guides', 'Guides', 2]);
$sth->execute([3, 'Produits', 'Produits', 3]);

$sth = $db->prepare('INSERT INTO ' . $_prefix . '_groups (gid, title, alias, weight) VALUES (?, ?, ?, ?)');
$sth->execute([1, 'À la une', 'A-la-une', 1]);
$sth->execute([2, 'Dernières actualités', 'Dernieres-actualites', 2]);

// Ảnh mẫu nằm ở uploads/news; module ảo thì chép sang thư mục riêng
$_image = function ($file) use ($module_upload) {
    $source = NV_UPLOADS_REAL_DIR . '/news/' . $file;
    if (!file_exists($source)) {
        return '';
    }
    if ($module_upload != 'news' and !nv_copyfile($source, NV_UPLOADS_REAL_DIR . '/' . $module_upload . '/' . $file)) {
        return '';
    }
    nv_news_make_thumbs($module_upload, $file);

    return $file;
};

$sth_row = $db->prepare('INSERT INTO ' . $_prefix . '_rows (id, catid, admin_id, title, alias, hometext, image, imagealt, status, addtime, edittime, publtime) VALUES (?, ?, 1, ?, ?, ?, ?, ?, 1, ?, ?, ?)');
$sth_content = $db->prepare('INSERT INTO ' . $_prefix . '_content (id, bodyhtml) VALUES (?, ?)');

$sth_row->execute([1, 1, 'Bienvenue sur VinCMS', 'Bienvenue-sur-VinCMS', 'VinCMS est un système de gestion de contenu libre et gratuit basé sur NukeViet 5.', $_image('vincms-1.jpg'), 'Bienvenue sur VinCMS', NV_CURRENTTIME - 14400, NV_CURRENTTIME - 14400, NV_CURRENTTIME - 14400]);
$sth_content->execute([1, '<p>VinCMS permet de créer des sites vitrines, d’actualités et de vente.</p><p>Il est basé sur NukeViet 5 et conserve la structure des modules, blocs et thèmes.</p>']);

$sth_row->execute([2, 2, 'Installer VinCMS sur un hébergement mutualisé', 'Installer-VinCMS', 'Configuration requise et étapes d’installation.', $_image('vincms-2.jpg'), 'Installer VinCMS sur un hébergement mutualisé', NV_CURRENTTIME - 10800, NV_CURRENTTIME - 10800, NV_CURRENTTIME - 10800]);
$sth_content->execute([2, '<p>PHP 8.2 ou plus et MySQL 5.7.9 ou MariaDB 10.2.2 ou plus sont requis.</p><ol><li>Envoyez les fichiers.</li><li>Créez une base de données.</li><li>Ouvrez /install/ et suivez les étapes.</li></ol>']);

$sth_row->execute([3, 2, 'Sécurité après l’installation', 'Securite-apres-installation', 'À faire juste après l’installation.', $_image('vincms-3.jpg'), 'Sécurité après l’installation', NV_CURRENTTIME - 7200, NV_CURRENTTIME - 7200, NV_CURRENTTIME - 7200]);
$sth_content->execute([3, '<ul><li>Installez un certificat SSL et utilisez HTTPS.</li><li>Activez le captcha et la validation en deux étapes.</li><li>Sauvegardez régulièrement.</li></ul>']);

$sth_row->execute([4, 3, 'Modules et thèmes sur VinCMS', 'Modules-et-themes', 'VinCMS reprend la structure de NukeViet 5.', $_image('vincms-4.jpg'), 'Modules et thèmes sur VinCMS', NV_CURRENTTIME - 3600, NV_CURRENTTIME - 3600, NV_CURRENTTIME - 3600]);
$sth_content->execute([4, '<p>Les ressources écrites pour NukeViet 5 sont utilisables. Testez-les avant la mise en ligne.</p>']);

$sth_row->execute([5, 1, 'Contacter l’assistance VinCMS', 'Assistance-VinCMS', 'Comment nous joindre.', $_image('vincms-5.jpg'), 'Contacter l’assistance VinCMS', NV_CURRENTTIME, NV_CURRENTTIME, NV_CURRENTTIME]);
$sth_content->execute([5, '<p>E-mail : support@vincms.com<br />Téléphone : 0904999955<br />Adresse : Hô Chi Minh-Ville, Vietnam</p>']);

// 1: tiêu điểm, 2: mới nhất
$db->query('INSERT INTO ' . $_prefix . '_group_rows (gid, id) VALUES (1, 1), (1, 2), (1, 3), (2, 1), (2, 2), (2, 3), (2, 4), (2, 5)');
