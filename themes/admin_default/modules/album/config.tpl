<form method="post" action="{$BASE_URL}&amp;{$smarty.const.NV_OP_VARIABLE}={$OP}" class="ajax-submit" novalidate>
    <div class="card mb-4">
        <div class="card-header fs-5 fw-medium">{$LANG->getModule('config_look')}</div>
        <div class="card-body">
        <div class="row mb-3">
            <div class="col-sm-6 offset-sm-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="show_banner" name="show_banner" value="1"{if $DATA.show_banner} checked{/if}>
                    <label class="form-check-label" for="show_banner">{$LANG->getModule('show_banner')}</label>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="banner_title" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('banner_title')}</label>
            <div class="col-sm-6 col-lg-5"><input type="text" class="form-control" id="banner_title" name="banner_title" value="{$DATA.banner_title}" maxlength="150"></div>
        </div>
        <div class="row mb-3">
            <label for="banner_intro" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('banner_intro')}</label>
            <div class="col-sm-6 col-lg-5"><input type="text" class="form-control" id="banner_intro" name="banner_intro" value="{$DATA.banner_intro}" maxlength="150"></div>
        </div>
        <div class="row mb-3">
            <div class="col-sm-6 offset-sm-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="show_sidebar" name="show_sidebar" value="1"{if $DATA.show_sidebar} checked{/if}>
                    <label class="form-check-label" for="show_sidebar">{$LANG->getModule('show_sidebar')}</label>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <label for="default_view" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('default_view')}</label>
            <div class="col-sm-6 col-lg-5">
                <select class="form-select" id="default_view" name="default_view">
                    <option value="grid"{if $DATA.default_view eq 'grid'} selected{/if}>{$LANG->getModule('view_grid')}</option>
                    <option value="list"{if $DATA.default_view eq 'list'} selected{/if}>{$LANG->getModule('view_list')}</option>
                </select>
            </div>
        </div>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header fs-5 fw-medium">{$LANG->getModule('config_home')}</div>
        <div class="card-body">
        <div class="row mb-3">
            <label for="home_type" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('home_type')}</label>
            <div class="col-sm-6 col-lg-5">
                <select class="form-select" id="home_type" name="home_type">
                    <option value="slideshow"{if $DATA.home_type eq 'slideshow'} selected{/if}>{$LANG->getModule('home_slideshow')}</option>
                    <option value="images"{if $DATA.home_type eq 'images'} selected{/if}>{$LANG->getModule('home_images')}</option>
                    <option value="cat"{if $DATA.home_type eq 'cat'} selected{/if}>{$LANG->getModule('home_cat')}</option>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <label for="home_album" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('home_album')}</label>
            <div class="col-sm-6 col-lg-5">
                <select class="form-select" id="home_album" name="home_album">
                    <option value="0">{$LANG->getModule('home_album_newest')}</option>
                    {foreach from=$ALBUMS item=album}
                    <option value="{$album.id}"{if $DATA.home_album eq $album.id} selected{/if}>{$album.title} ({$album.num_images} {$LANG->getModule('site_images')})</option>
                    {/foreach}
                </select>
            </div>
        </div>
        <div class="row mb-3" data-home-type="images">
            <label for="home_per_page" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('home_per_page')}</label>
            <div class="col-sm-6 col-lg-5"><input type="number" class="form-control" id="home_per_page" name="home_per_page" value="{$DATA.home_per_page}" min="1" max="200"></div>
        </div>
        <div class="row mb-3" data-home-type="cat">
            <label for="home_cat_num" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('home_cat_num')}</label>
            <div class="col-sm-6 col-lg-5"><input type="number" class="form-control" id="home_cat_num" name="home_cat_num" value="{$DATA.home_cat_num}" min="1" max="50"></div>
        </div>
        <div class="row mb-3" data-home-type="cat">
            <label for="home_cats_page" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('home_cats_page')}</label>
            <div class="col-sm-6 col-lg-5"><input type="number" class="form-control" id="home_cats_page" name="home_cats_page" value="{$DATA.home_cats_page}" min="1" max="50"></div>
        </div>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header fs-5 fw-medium">{$LANG->getModule('config_detail')}</div>
        <div class="card-body">
        <div class="row mb-3">
            <label for="detail_type" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('display')}</label>
            <div class="col-sm-6 col-lg-5">
                <select class="form-select" id="detail_type" name="detail_type">
                    <option value="grid"{if $DATA.detail_type eq 'grid'} selected{/if}>{$LANG->getModule('display_grid')}</option>
                    <option value="slideshow"{if $DATA.detail_type eq 'slideshow'} selected{/if}>{$LANG->getModule('display_slideshow')}</option>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <label for="images_per_page" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('images_per_page')}</label>
            <div class="col-sm-6 col-lg-5"><input type="number" class="form-control" id="images_per_page" name="images_per_page" value="{$DATA.images_per_page}" min="4" max="200"></div>
        </div>
        <div class="row mb-3">
            <label for="related_num" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('related_num')}</label>
            <div class="col-sm-6 col-lg-5"><input type="number" class="form-control" id="related_num" name="related_num" value="{$DATA.related_num}" min="0" max="50"></div>
        </div>
        <div class="row mb-3">
            <label for="cat_per_page" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('cat_per_page')}</label>
            <div class="col-sm-6 col-lg-5"><input type="number" class="form-control" id="cat_per_page" name="cat_per_page" value="{$DATA.cat_per_page}" min="1" max="100"></div>
        </div>
        <div class="row mb-3">
            <label for="author" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('author_default')}</label>
            <div class="col-sm-6 col-lg-5"><input type="text" class="form-control" id="author" name="author" value="{$DATA.author}" maxlength="150"></div>
        </div>
        <div class="row mb-3">
            <div class="col-sm-6 offset-sm-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="allow_download" name="allow_download" value="1"{if $DATA.allow_download} checked{/if}>
                    <label class="form-check-label" for="allow_download">{$LANG->getModule('allow_download')}</label>
                </div>
            </div>
        </div>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header fs-5 fw-medium">{$LANG->getModule('config_slide')}</div>
        <div class="card-body">
        <div class="row mb-3">
            <label for="slide_time" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('slide_time')}</label>
            <div class="col-sm-6 col-lg-5"><input type="number" class="form-control" id="slide_time" name="slide_time" value="{$DATA.slide_time}" min="1" max="60"></div>
        </div>
        <div class="row mb-3">
            <label for="slide_effect" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('slide_effect')}</label>
            <div class="col-sm-6 col-lg-5">
                <select class="form-select" id="slide_effect" name="slide_effect">
                    <option value="slide"{if $DATA.slide_effect eq 'slide'} selected{/if}>{$LANG->getModule('effect_slide')}</option>
                    <option value="fade"{if $DATA.slide_effect eq 'fade'} selected{/if}>{$LANG->getModule('effect_fade')}</option>
                </select>
            </div>
        </div>
        <div class="row mb-3">
            <label for="audio" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('audio_default')}</label>
            <div class="col-sm-6 col-lg-5"><input type="text" class="form-control" id="audio" name="audio" value="{$DATA.audio}" maxlength="255"><div class="form-text">{$LANG->getModule('audio_note')}</div></div>
        </div>
        <div class="row mb-3">
            <div class="col-sm-6 offset-sm-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="slide_thumbs" name="slide_thumbs" value="1"{if $DATA.slide_thumbs} checked{/if}>
                    <label class="form-check-label" for="slide_thumbs">{$LANG->getModule('slide_thumbs')}</label>
                </div>
            </div>
        </div>
        </div>
    </div>
    <div class="card mb-4">
        <div class="card-header fs-5 fw-medium">{$LANG->getModule('config_upload')}</div>
        <div class="card-body">
        <div class="row mb-3">
            <label for="max_size" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('max_size')}</label>
            <div class="col-sm-6 col-lg-5"><input type="number" class="form-control" id="max_size" name="max_size" value="{$DATA.max_size}" min="600" max="6000"></div>
        </div>
        <div class="row mb-3">
            <label for="thumb_size" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('thumb_size')}</label>
            <div class="col-sm-6 col-lg-5"><input type="number" class="form-control" id="thumb_size" name="thumb_size" value="{$DATA.thumb_size}" min="150" max="1200"></div>
        </div>
        <div class="row mb-3">
            <label for="quality" class="col-sm-4 col-form-label text-sm-end">{$LANG->getModule('quality')}</label>
            <div class="col-sm-6 col-lg-5"><input type="number" class="form-control" id="quality" name="quality" value="{$DATA.quality}" min="40" max="100"></div>
        </div>
        <div class="row mb-3">
            <div class="col-sm-6 offset-sm-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="keep_original" name="keep_original" value="1"{if $DATA.keep_original} checked{/if}>
                    <label class="form-check-label" for="keep_original">{$LANG->getModule('keep_original')}</label>
                </div>
            </div>
        </div>
        <p class="text-muted offset-sm-4">{$LANG->getModule('config_upload_note')}</p>
        <div class="row mb-3">
            <div class="col-sm-6 offset-sm-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="alias_lower" name="alias_lower" value="1"{if $DATA.alias_lower} checked{/if}>
                    <label class="form-check-label" for="alias_lower">{$LANG->getModule('alias_lower')}</label>
                </div>
            </div>
        </div>
        </div>
    </div>
    <input type="hidden" name="save" value="1">
    <input type="hidden" name="checkss" value="{$CHECKSS}">
    <div class="text-center"><button type="submit" class="btn btn-primary">{$LANG->getGlobal('save')}</button></div>
</form>
