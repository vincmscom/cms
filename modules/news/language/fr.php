<?php

/**
 * VinCMS - Module tin tức
 * @license GNU/GPL version 2 or any later version
 */

if (!defined('NV_MAINFILE')) {
    exit('Stop!!!');
}

$lang_translator['author'] = 'VinCMS <support@vincms.com>';
$lang_translator['createdate'] = '23/12/2026, 00:00';
$lang_translator['copyright'] = '@Copyright (C) 2026 VinCMS';
$lang_translator['info'] = '';
$lang_translator['langtype'] = 'lang_module';

$lang_module['add_article'] = 'Nouvel article';
$lang_module['edit_article'] = 'Modifier l’article';
$lang_module['categories'] = 'Rubriques';
$lang_module['category'] = 'Rubrique';
$lang_module['add_category'] = 'Ajouter une rubrique';
$lang_module['edit_category'] = 'Modifier la rubrique';
$lang_module['all_categories'] = 'Toutes les rubriques';
$lang_module['choose_category'] = 'Choisir une rubrique';
$lang_module['parent'] = 'Rubrique parente';
$lang_module['groups'] = 'Groupes d’articles';
$lang_module['add_group'] = 'Ajouter un groupe';
$lang_module['edit_group'] = 'Modifier le groupe';
$lang_module['num_articles'] = 'Articles';
$lang_module['config'] = 'Configuration';
$lang_module['title'] = 'Titre';
$lang_module['alias'] = 'Alias d’URL';
$lang_module['alias_auto'] = 'Laisser vide pour générer';
$lang_module['hometext'] = 'Résumé';
$lang_module['bodyhtml'] = 'Contenu';
$lang_module['image'] = 'Image à la une';
$lang_module['imagealt'] = 'Description de l’image';
$lang_module['seo_description'] = 'Description SEO';
$lang_module['keywords'] = 'Mots-clés';
$lang_module['publtime'] = 'Date de publication';
$lang_module['publtime_note'] = 'Choisissez une date future pour programmer.';
$lang_module['publish'] = 'Publier';
$lang_module['unpublish'] = 'Dépublier';
$lang_module['save_draft'] = 'Enregistrer le brouillon';
$lang_module['published'] = 'Publié';
$lang_module['draft'] = 'Brouillon';
$lang_module['scheduled'] = 'Programmé';
$lang_module['status'] = 'Statut';
$lang_module['all_status'] = 'Tous les statuts';
$lang_module['show'] = 'Visible';
$lang_module['hide'] = 'Masqué';
$lang_module['weight'] = 'Ordre';
$lang_module['views'] = 'Vues';
$lang_module['view'] = 'Voir';
$lang_module['actions'] = 'Actions';
$lang_module['search_title'] = 'Rechercher par titre';
$lang_module['no_articles'] = 'Aucun article';
$lang_module['no_data'] = 'Aucune donnée';
$lang_module['confirm_delete'] = 'Supprimer cet élément ? Action irréversible.';
$lang_module['related'] = 'Articles liés';
$lang_module['draft_preview'] = 'Article non publié, visible seulement par les administrateurs.';
$lang_module['per_page'] = 'Articles par page';
$lang_module['error_title'] = 'Veuillez saisir un titre';
$lang_module['error_cat'] = 'Veuillez choisir une rubrique';
$lang_module['error_body'] = 'Veuillez saisir le contenu';
$lang_module['error_cat_used'] = 'Cette rubrique contient encore des articles ou des sous-rubriques';
$lang_module['error_parent'] = 'Rubrique parente non valide';
$lang_module['error_key'] = 'Format de clé API non valide';
$lang_module['ai_title'] = 'Rédaction par l’IA Gemini';
$lang_module['ai_topic'] = 'Sujet de l’article';
$lang_module['ai_tone'] = 'Ton';
$lang_module['ai_tone_default'] = 'Neutre et lisible';
$lang_module['ai_words'] = 'Mots';
$lang_module['ai_source'] = 'Documentation (facultatif) : notes et chiffres à suivre';
$lang_module['ai_run'] = 'Rédiger';
$lang_module['ai_note'] = 'L’IA peut se tromper. Relisez avant de publier. Google peut utiliser les données de l’offre gratuite pour améliorer ses produits.';
$lang_module['ai_overwrite'] = 'Le texte actuel sera remplacé par le brouillon de l’IA. Continuer ?';
$lang_module['ai_key'] = 'Clé API Gemini';
$lang_module['ai_key_saved'] = 'Clé enregistrée. Laisser vide pour la conserver';
$lang_module['ai_key_note'] = 'Obtenez une clé sur aistudio.google.com/apikey. Elle est chiffrée avant enregistrement.';
$lang_module['ai_key_delete'] = 'Supprimer la clé enregistrée';
$lang_module['ai_model'] = 'Modèle';
$lang_module['ai_load_models'] = 'Charger la liste';
$lang_module['ai_model_note'] = 'Enregistrez d’abord la clé, puis chargez la liste des modèles disponibles.';
$lang_module['ai_no_key'] = 'Aucune clé API Gemini.';
$lang_module['ai_no_topic'] = 'Veuillez saisir un sujet';
$lang_module['ai_quota'] = 'Quota Gemini dépassé. Réessayez plus tard.';
$lang_module['ai_busy'] = 'Les serveurs Gemini sont surchargés. Les nouvelles tentatives et le modèle de secours ont échoué. Réessayez dans quelques minutes.';
$lang_module['ai_failed'] = 'La requête Gemini a échoué';
$lang_module['ai_empty'] = 'Réponse Gemini vide ou non valide, réessayez';
$lang_module['no_curl'] = 'PHP cURL n’est pas activé : l’IA est indisponible.';
$lang_module['siteinfo_publtime'] = 'Articles publiés';
$lang_module['siteinfo_drafts'] = 'Brouillons en attente';
$lang_module['siteinfo_totalpost'] = 'Total des articles';
$lang_module['home_config'] = 'Affichage de la page d’accueil';
$lang_module['home_view'] = 'Présentation de l’accueil';
$lang_module['view_list'] = 'Articles en liste';
$lang_module['view_grid'] = 'Articles en grille';
$lang_module['view_cat'] = 'Par rubrique';
$lang_module['home_cat_num'] = 'Articles par rubrique';
$lang_module['home_cat_num_note'] = 'Pour la présentation « Par rubrique » uniquement.';
$lang_module['tags'] = 'Mots-clés';
$lang_module['block_numrow'] = 'Nombre d\'articles';
$lang_module['block_showimage'] = 'Afficher les images';
$lang_module['block_days'] = 'Sur les derniers jours';
$lang_module['block_group'] = 'Groupe d\'articles';
$lang_module['block_title_length'] = 'Tronquer les noms (0 : non)';
