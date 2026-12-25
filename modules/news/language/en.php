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

$lang_module['add_article'] = 'New article';
$lang_module['edit_article'] = 'Edit article';
$lang_module['categories'] = 'Categories';
$lang_module['category'] = 'Category';
$lang_module['add_category'] = 'Add category';
$lang_module['edit_category'] = 'Edit category';
$lang_module['all_categories'] = 'All categories';
$lang_module['choose_category'] = 'Choose a category';
$lang_module['parent'] = 'Parent category';
$lang_module['groups'] = 'News groups';
$lang_module['add_group'] = 'Add group';
$lang_module['edit_group'] = 'Edit group';
$lang_module['num_articles'] = 'Articles';
$lang_module['config'] = 'Settings';
$lang_module['title'] = 'Title';
$lang_module['alias'] = 'URL alias';
$lang_module['alias_auto'] = 'Leave empty to generate';
$lang_module['hometext'] = 'Summary';
$lang_module['bodyhtml'] = 'Content';
$lang_module['image'] = 'Cover image';
$lang_module['imagealt'] = 'Image description';
$lang_module['seo_description'] = 'SEO description';
$lang_module['keywords'] = 'Keywords';
$lang_module['publtime'] = 'Publish time';
$lang_module['publtime_note'] = 'Choose a future time to schedule.';
$lang_module['publish'] = 'Publish';
$lang_module['unpublish'] = 'Unpublish';
$lang_module['save_draft'] = 'Save draft';
$lang_module['published'] = 'Published';
$lang_module['draft'] = 'Draft';
$lang_module['scheduled'] = 'Scheduled';
$lang_module['status'] = 'Status';
$lang_module['all_status'] = 'All statuses';
$lang_module['show'] = 'Visible';
$lang_module['hide'] = 'Hidden';
$lang_module['weight'] = 'Order';
$lang_module['views'] = 'Views';
$lang_module['view'] = 'View';
$lang_module['actions'] = 'Actions';
$lang_module['search_title'] = 'Search by title';
$lang_module['no_articles'] = 'No articles yet';
$lang_module['no_data'] = 'Nothing here yet';
$lang_module['confirm_delete'] = 'Delete this item? This cannot be undone.';
$lang_module['related'] = 'Related articles';
$lang_module['draft_preview'] = 'This article is not published; only administrators can see it.';
$lang_module['per_page'] = 'Articles per page';
$lang_module['error_title'] = 'Please enter a title';
$lang_module['error_cat'] = 'Please choose a category';
$lang_module['error_body'] = 'Please enter the content';
$lang_module['error_cat_used'] = 'This category still has articles or subcategories';
$lang_module['error_parent'] = 'Invalid parent category';
$lang_module['error_key'] = 'The API key format is not valid';
$lang_module['ai_title'] = 'Gemini AI draft writer';
$lang_module['ai_topic'] = 'Article topic';
$lang_module['ai_tone'] = 'Tone';
$lang_module['ai_tone_default'] = 'Neutral, easy to read';
$lang_module['ai_words'] = 'Words';
$lang_module['ai_source'] = 'Source material (optional): notes and figures the AI should follow';
$lang_module['ai_run'] = 'Write draft';
$lang_module['ai_note'] = 'AI can be wrong. Read and check before publishing. Google may use free-tier data to improve its products.';
$lang_module['ai_overwrite'] = 'The current text will be replaced by the AI draft. Continue?';
$lang_module['ai_key'] = 'Gemini API key';
$lang_module['ai_key_saved'] = 'A key is saved. Leave empty to keep it';
$lang_module['ai_key_note'] = 'Get a key at aistudio.google.com/apikey. It is encrypted before being stored.';
$lang_module['ai_key_delete'] = 'Delete the saved key';
$lang_module['ai_model'] = 'Model';
$lang_module['ai_load_models'] = 'Load list';
$lang_module['ai_model_note'] = 'Save the key first, then load the list of models your key can use.';
$lang_module['ai_no_key'] = 'No Gemini API key yet.';
$lang_module['ai_no_topic'] = 'Please enter a topic';
$lang_module['ai_quota'] = 'Gemini quota exceeded. Please try again later.';
$lang_module['ai_busy'] = 'Gemini servers are overloaded. Retries and the fallback model did not succeed. Please try again in a few minutes.';
$lang_module['ai_failed'] = 'Gemini request failed';
$lang_module['ai_empty'] = 'Gemini returned an empty or invalid answer, please retry';
$lang_module['no_curl'] = 'PHP cURL is not enabled, so AI is unavailable.';
$lang_module['siteinfo_publtime'] = 'Published articles';
$lang_module['siteinfo_drafts'] = 'Drafts waiting';
$lang_module['siteinfo_totalpost'] = 'Total articles';
$lang_module['home_config'] = 'Home page display';
$lang_module['home_view'] = 'Home page layout';
$lang_module['view_list'] = 'Articles as a list';
$lang_module['view_grid'] = 'Articles as a grid';
$lang_module['view_cat'] = 'By category';
$lang_module['home_cat_num'] = 'Articles per category';
$lang_module['home_cat_num_note'] = 'Used by the "By category" layout only.';
$lang_module['tags'] = 'Tags';
$lang_module['block_numrow'] = 'Number of articles';
$lang_module['block_showimage'] = 'Show images';
$lang_module['block_days'] = 'Within recent days';
$lang_module['block_group'] = 'Article group';
$lang_module['block_title_length'] = 'Trim names to characters (0: no trim)';
