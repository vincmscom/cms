;
/**
 * NukeViet Content Management System
 * @version 5.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2026 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

var nv_aryDayName = "Chủ nhật;Thứ Hai;Thứ Ba;Thứ Tư;Thứ Năm;Thứ Sáu;Thứ Bảy".split(";"),
    nv_aryDayNS = "CN Hai Ba Tư Năm Sáu Bảy".split(" "),
    nv_aryMonth = "Tháng Một;Tháng Hai;Tháng Ba;Tháng Tư;Tháng Năm;Tháng Sáu;Tháng Bảy;Tháng Tám;Tháng Chín;Tháng Mười;Tháng Mười một;Tháng Mười hai".split(";"),
    nv_aryMS = "Tháng 1;Tháng 2;Tháng 3;Tháng 4;Tháng 5;Tháng 6;Tháng 7;Tháng 8;Tháng 9;Tháng 10;Tháng 11;Tháng 12".split(";"),
    nv_admlogout_confirm = ["Bạn thực sự muốn thoát khỏi tài khoản Quản trị?", "Toàn bộ thông tin đăng nhập đã được xóa. Bạn đã thoát khỏi tài khoản Quản trị"],
    nv_is_del_confirm = ["Bạn thực sự muốn xóa? Nếu đồng ý, tất cả dữ liệu liên quan sẽ bị xóa. Bạn sẽ không thể phục hồi lại chúng sau này", "Lệnh Xóa đã được thực hiện", "Vì một lý do nào đó lệnh Xóa đã không được thực hiện"],
    nv_is_change_act_confirm = ["Bạn thực sự muốn thực hiện lệnh 'Thay đổi'?", "Lệnh 'Thay đổi' đã được thực hiện", "Vì một lý do nào đó lệnh 'Thay đổi' đã không được thực hiện"],
    nv_is_empty_confirm = ["Bạn thực sự muốn thực hiện lệnh 'Làm rỗng'?", "Lệnh 'Làm rỗng' đã được thực hiện", "Vì một lý do nào đó lệnh 'Làm rỗng' đã không được thực hiện"],
    nv_is_recreate_confirm = ["Bạn thực sự muốn thực hiện lệnh 'Cài lại'?", "Lệnh 'Cài lại' đã được thực hiện", "Vì một lý do nào đó lệnh 'Cài lại' đã không được thực hiện"],
    nv_is_add_user_confirm = ["Bạn thực sự muốn thêm người dùng này vào nhóm?", "Lệnh 'Thêm vào nhóm' đã được thực hiện", "Vì một lý do nào đó lệnh 'Thêm vào nhóm' đã không được thực hiện"],
    nv_is_exclude_user_confirm = ["Bạn thực sự muốn loại thành viên này ra khỏi nhóm?", "Lệnh 'Loại khỏi nhóm' đã được thực hiện", "Vì một lý do nào đó lệnh 'Loại khỏi nhóm' đã không được thực hiện"],
    nv_gotoString = "Chọn tháng hiện tại",
    nv_todayString = "Hôm nay",
    nv_weekShortString = "Tuần",
    nv_weekString = "Tuần",
    nv_scrollLeftMessage = "Click để di chuyển đến tháng trước. Giữ chuột để di chuyển tự động.",
    nv_scrollRightMessage = "Click để di chuyển đến tháng sau. Giữ chuột để di chuyển tự động.",
    nv_selectMonthMessage = "Click để chọn tháng.",
    nv_selectYearMessage = "Click để chọn năm.",
    nv_selectDateMessage = "Chọn ngày [date].",
    nv_loadingText = "Đang tải...",
    nv_loadingTitle = "Click để thôi",
    nv_focusTitle = "Click để xem tiếp",
    nv_fullExpandTitle = "Mở rộng kích thước thực tế (f)",
    nv_restoreTitle = "Click để đóng hình ảnh, Click và kéo để di chuyển. Sử dụng phím mũi tên Tiếp theo và Quay lại.",
    nv_error_login = "Lỗi: Bạn chưa khai báo tên đăng nhập hoặc khai báo không đúng. Tên đăng nhập phải bao gồm những ký tự có trong bảng chữ cái latin, số và dấu gạch dưới. Số ký tự tối đa là [max], tối thiểu là [min]",
    nv_error_password = "Lỗi: Bạn chưa khai báo mật khẩu hoặc khai báo không đúng. Mật khẩu phải bao gồm những ký tự có trong bảng chữ cái latin, số và dấu gạch dưới. Số ký tự tối đa là [max], tối thiểu là [min]",
    nv_error_email = "Lỗi: Bạn chưa khai báo địa chỉ hộp thư điện tử hoặc khai báo không đúng quy định",
    nv_error_seccode = "Lỗi: Bạn chưa khai báo Mã bảo mật hoặc khai báo không đúng. Mã bảo mật phải là một dãy số có chiều dài là [num] ký tự được thể hiện trong hình bên",
    nv_login_failed = "Lỗi: Vì một lý do nào đó, hệ thống không tiếp nhận tài khoản của bạn. Hãy thử khai báo lại lần nữa",
    nv_content_failed = "Lỗi: Vì một lý do nào đó, hệ thống không tiếp nhận thông tin của bạn. Hãy thử khai báo lại lần nữa",
    nv_required = "Trường này là bắt buộc.",
    nv_remote = "Xin vui lòng sửa chữa trường này.",
    nv_email = "Xin vui lòng nhập địa chỉ email hợp lệ.",
    nv_phone = "Xin vui lòng nhập số điện thoại hợp lệ.",
    nv_url = "Xin vui lòng nhập URL hợp lệ.",
    nv_date = "Xin vui lòng nhập ngày hợp lệ.",
    nv_dateISO = "Xin vui lòng nhập ngày hợp lệ (ISO).",
    nv_number = "Xin vui lòng nhập số hợp lệ.",
    nv_digits = "Xin vui lòng nhập chỉ chữ số",
    nv_creditcard = "Xin vui lòng nhập số thẻ tín dụng hợp lệ.",
    nv_equalTo = "Xin vui lòng nhập cùng một giá trị một lần nữa.",
    nv_accept = "Xin vui lòng nhập giá trị có phần mở rộng hợp lệ.",
    nv_maxlength = "Xin vui lòng nhập không quá {0} ký tự.",
    nv_minlength = "Xin vui lòng nhập ít nhất {0} ký tự.",
    nv_rangelength = "Xin vui lòng nhập một giá trị giữa {0} và {1} ký tự.",
    nv_exactlength = "Xin vui lòng nhập {0} ký tự.",
    nv_range = "Xin vui lòng nhập một giá trị giữa {0} và {1}.",
    nv_max = "Xin vui lòng nhập một giá trị nhỏ hơn hoặc bằng {0}.",
    nv_min = "Xin vui lòng nhập một giá trị lớn hơn hoặc bằng {0}.",
    nv_maxcheck = "Xin vui lòng chọn nhiều nhất {0} giá trị.",
    nv_mincheck = "Xin vui lòng chọn ít nhất {0} giá trị.",
    nv_rangecheck = "Xin vui lòng chọn từ {0} đến {1} giá trị.",
    // Contact
    nv_fullname = "Họ tên nhập không hợp lệ.",
    nv_title = "Bạn chưa nhập tiêu đề.",
    nv_content = "Nội dung không được để trống.",
    nv_code = "Mã bảo mật không đúng.",
    nv_close = "Đóng",
    nv_confirm = "Xác nhận",
    nv_please_check = "Xin vui lòng chọn ít nhất một dòng để thao tác",
    // Message before unload
    nv_msgbeforeunload = "Dữ liệu chưa được lưu. Bạn sẽ bị mất dữ liệu nếu thoát khỏi trang này. Bạn có đồng ý thoát không?",
    // ErrorMessage
    verify_not_robot = "Xác minh bạn không phải là robot",
    NVJL = [];
NVJL.errorRequest = "Đã có lỗi xảy ra trong quá trình truy vấn.";
NVJL.errortimeout = "Thời gian chờ thực thi yêu cầu đã quá thời lượng cho phép.";
NVJL.errornotmodified = "Trình duyệt nhận được thông báo về nội dung tập tin không thay đổi, nhưng không tìm thấy nội dung lưu trữ từ bộ nhớ đệm.";
NVJL.errorparseerror = "Định dạng XML/Json không hợp lệ.";
NVJL.error304 = "Nội dung không đổi. Tài liệu có nội dung giống trong bộ nhớ đệm.";
NVJL.error400 = "Yêu cầu truy vấn không hợp lệ.";
NVJL.error401 = "Truy vấn bị từ chối.";
NVJL.error403 = "Yêu cầu bị đình chỉ.";
NVJL.error404 = "Không tìm thấy tập tin yêu cầu. Có thể do URL không hợp lệ hoặc tập tin không tồn tại trên máy chủ.";
NVJL.error406 = "Không được chấp nhận. Trình duyệt không chấp nhận kiểu MIME của tập tin được yêu cầu.";
NVJL.error500 = "Lỗi từ phía máy chủ nội bộ.";
NVJL.error502 = "Web server nhận được phản hồi không hợp lệ trong khi hoạt động như một gateway hoặc proxy. Bạn nhận được thông báo lỗi khi cố gắng chạy một kịch bản CGI.";
NVJL.error503 = "Dịch vụ không khả dụng.";

var nukeviet = nukeviet || {};
nukeviet.i18n = nukeviet.i18n || {};
nukeviet.i18n.WebAuthnErrors = {
    creat: {
        NotAllowedError: 'Bạn đã từ chối yêu cầu',
        ConstraintError: 'Một ràng buộc nào đó trong cấu hình của yêu cầu không được đáp ứng',
        InvalidStateError: 'Khóa này đã được đăng ký trước đó, xin vui lòng tạo khóa khác',
        TypeError: 'Một tham số trong yêu cầu không hợp lệ, xin vui lòng tải lại trang và thử lại',
        SecurityError: 'Một vấn đề bảo mật xảy ra trong quá trình đăng ký, xin vui lòng tải lại trang và thử lại',
        AbortError: 'Bạn đã hủy bỏ yêu cầu',
        NotSupportedError: 'Trình duyệt hoặc thiết bị không hỗ trợ WebAuthn hoặc không hỗ trợ tham số cụ thể được yêu cầu',
        NotReadableError: 'Không thể đọc dữ liệu từ thiết bị xác thực',
        NotFoundError: 'Không tìm thấy thiết bị xác thực phù hợp hoặc không có thiết bị nào sẵn sàng cho yêu cầu',
        DataError: 'Có lỗi xảy ra trong dữ liệu cung cấp',
        OperationError: 'Lỗi nội bộ trong quá trình xác thực, kiểm tra lại trình duyệt hoặc thiết bị',
        TimeoutError: 'Quá trình xác thực quá lâu, xin vui lòng tải lại trang và thử lại',
        InvalidAccessError: 'Truy cập không hợp pháp và bị chặn'
    },
    get: {
        NotAllowedError: 'Bạn đã từ chối yêu cầu xác thực',
        SecurityError: 'Yêu cầu không an toàn nên không thể thực hiện, xin vui lòng tải lại trang và thử lại',
        TimeoutError: 'Quá trình xác thực hoặc đăng ký đã hết thời gian chờ',
        AbortError: 'Bạn đã hủy bỏ yêu cầu',
        NotSupportedError: 'Trình duyệt hoặc thiết bị không hỗ trợ WebAuthn',
        ConstraintError: 'Các ràng buộc (constraints) không được đáp ứng (ví dụ: userVerification), xin vui lòng tải lại trang và thử lại',
        InvalidStateError: 'Trạng thái không hợp lệ (ví dụ: PublicKeyCredential đã bị hủy), xin vui lòng tải lại trang và thử lại',
        EncodingError: 'Lỗi liên quan đến mã hóa dữ liệu (ví dụ: Base64 URL-encoded không hợp lệ), xin vui lòng tải lại trang và thử lại'
    },
    unknow: 'Lỗi không xác định, xin vui lòng tải lại trang và thử lại'
};
nukeviet.i18n.errorSessExp = 'Phiên đã hết hạn hoặc có lỗi khác, vui lòng tải lại trang và thử lại';
nukeviet.i18n.close = 'Đóng';
nukeviet.i18n.seccode1 = 'Xác minh &quot;Tôi không phải người máy&quot;';
nukeviet.i18n.seccode = 'Mã bảo mật';
nukeviet.i18n.captcharefresh = 'Thay mới';
nukeviet.i18n.confirmAction = 'Bạn có xác nhận thực hiện không?';

;
/*! @license DOMPurify 3.4.17 | (c) Cure53 and other contributors | Released under the Apache license 2.0 and Mozilla Public License 2.0 | github.com/cure53/DOMPurify/blob/3.4.17/LICENSE */
(function(e,t){typeof exports==`object`&&typeof module<`u`?module.exports=t():typeof define==`function`&&define.amd?define([],t):(e=typeof globalThis<`u`?globalThis:e||self,e.DOMPurify=t())})(this,function(){"use strict";function e(e,t){this.v=e,this.k=t}function t(e,t){(t==null||t>e.length)&&(t=e.length);for(var n=0,r=Array(t);n<t;n++)r[n]=e[n];return r}function n(e){if(Array.isArray(e))return e}function r(e,t){var n=e==null?null:typeof Symbol<`u`&&e[Symbol.iterator]||e[`@@iterator`];if(n!=null){var r,i,a,o,s=[],c=!0,l=!1;try{if(a=(n=n.call(e)).next,t===0){if(Object(n)!==n)return;c=!1}else for(;!(c=(r=a.call(n)).done)&&(s.push(r.value),s.length!==t);c=!0);}catch(e){l=!0,i=e}finally{try{if(!c&&n.return!=null&&(o=n.return(),Object(o)!==o))return}finally{if(l)throw i}}return s}}function i(){throw TypeError(`Invalid attempt to destructure non-iterable instance.
In order to be iterable, non-array objects must have a [Symbol.iterator]() method.`)}
/*! regenerator-runtime -- Copyright (c) 2014-present, Facebook, Inc. -- license (MIT): https://github.com/babel/babel/blob/main/packages/babel-helpers/LICENSE */
function a(e,t){return n(e)||r(e,t)||o(e,t)||i()}function o(e,n){if(e){if(typeof e==`string`)return t(e,n);var r={}.toString.call(e).slice(8,-1);return r===`Object`&&e.constructor&&(r=e.constructor.name),r===`Map`||r===`Set`?Array.from(e):r===`Arguments`||/^(?:Ui|I)nt(?:8|16|32)(?:Clamped)?Array$/.test(r)?t(e,n):void 0}}function s(t){var n,r;function i(n,r){try{var o=t[n](r),s=o.value,c=s instanceof e;Promise.resolve(c?s.v:s).then(function(e){if(c){var r=n===`return`&&s.k?n:`next`;if(!s.k||e.done)return i(r,e);e=t[r](e).value}a(!!o.done,e)},function(e){i(`throw`,e)})}catch(e){a(2,e)}}function a(e,t){e===2?n.reject(t):n.resolve({value:t,done:e}),(n=n.next)?i(n.key,n.arg):r=null}this._invoke=function(e,t){return new Promise(function(a,o){var s={key:e,arg:t,resolve:a,reject:o,next:null};r?r=r.next=s:(n=r=s,i(e,t))})},typeof t.return!=`function`&&(this.return=void 0)}s.prototype[typeof Symbol==`function`&&Symbol.asyncIterator||`@@asyncIterator`]=function(){return this},s.prototype.next=function(e){return this._invoke(`next`,e)},s.prototype.throw=function(e){return this._invoke(`throw`,e)},s.prototype.return=function(e){return this._invoke(`return`,e)};let c=Object.entries,l=Object.setPrototypeOf,u=Object.isFrozen,d=Object.getPrototypeOf,f=Object.getOwnPropertyDescriptor,p=Object.freeze,m=Object.seal,h=Object.create,ee=typeof Reflect<`u`&&Reflect,g=ee.apply,te=ee.construct;p||(p=function(e){return e}),m||(m=function(e){return e}),g||(g=function(e,t){var n=[...arguments].slice(2);return e.apply(t,n)}),te||(te=function(e){return new e(...[...arguments].slice(1))});let _=E(Array.prototype.forEach);Array.prototype.indexOf;let ne=E(Array.prototype.lastIndexOf),re=E(Array.prototype.pop),ie=E(Array.prototype.push),ae=E(Array.prototype.slice),oe=E(Array.prototype.splice),v=Array.isArray,se=D(Set),ce=E(Set.prototype.add),le=E(Set.prototype.has),y=E(String.prototype.toLowerCase),ue=E(String.prototype.toString),de=E(String.prototype.match),fe=E(String.prototype.replace),pe=E(String.prototype.indexOf),me=E(String.prototype.trim),he=E(Number.prototype.toString),b=E(Boolean.prototype.toString),x=typeof BigInt>`u`?null:E(BigInt.prototype.toString),ge=typeof Symbol>`u`?null:E(Symbol.prototype.toString),S=E(Object.prototype.hasOwnProperty),C=E(Object.prototype.toString),w=E(RegExp.prototype.test),T=D(TypeError);function E(e){return function(t){t instanceof RegExp&&(t.lastIndex=0);var n=[...arguments].slice(1);return g(e,t,n)}}function D(e){return function(){return te(e,[...arguments])}}function O(e,t){let n=arguments.length>2&&arguments[2]!==void 0?arguments[2]:y;if(l&&l(e,null),!v(t))return e;let r=t.length;for(;r--;){let i=t[r];if(typeof i==`string`){let e=n(i);e!==i&&(u(t)||(t[r]=e),i=e)}e[i]=!0}return e}function _e(e){for(let t=0;t<e.length;t++)S(e,t)||(e[t]=null);return e}function k(e){let t=h(null);for(let r of c(e)){var n=a(r,2);let i=n[0],o=n[1];S(e,i)&&(t[i]=v(o)?_e(o):o&&typeof o==`object`&&o.constructor===Object?k(o):o)}return t}function ve(e){switch(typeof e){case`string`:return e;case`number`:return he(e);case`boolean`:return b(e);case`bigint`:return x?x(e):`0`;case`symbol`:return ge?ge(e):`Symbol()`;case`undefined`:return C(e);case`function`:case`object`:{if(e===null)return C(e);let t=e,n=A(t,`toString`);if(typeof n==`function`){let e=n(t);return typeof e==`string`?e:C(e)}return C(e)}default:return C(e)}}function A(e,t){for(;e!==null;){let n=f(e,t);if(n){if(n.get)return E(n.get);if(typeof n.value==`function`)return E(n.value)}e=d(e)}function n(){return null}return n}function ye(e,t){for(;e!==null;){let n=f(e,t);if(n)return n.get?E(n.get):null;e=d(e)}return null}function be(e){try{return w(e,``),!0}catch(e){return!1}}let xe=p(/* @__PURE__ */ `a.abbr.acronym.address.area.article.aside.audio.b.bdi.bdo.big.blink.blockquote.body.br.button.canvas.caption.center.cite.code.col.colgroup.content.data.datalist.dd.decorator.del.details.dfn.dialog.dir.div.dl.dt.element.em.fieldset.figcaption.figure.font.footer.form.h1.h2.h3.h4.h5.h6.head.header.hgroup.hr.html.i.img.input.ins.kbd.label.legend.li.main.map.mark.marquee.menu.menuitem.meter.nav.nobr.ol.optgroup.option.output.p.picture.pre.progress.q.rp.rt.ruby.s.samp.search.section.select.shadow.slot.small.source.spacer.span.strike.strong.style.sub.summary.sup.table.tbody.td.template.textarea.tfoot.th.thead.time.tr.track.tt.u.ul.var.video.wbr`.split(`.`)),Se=p(/* @__PURE__ */ `svg.a.altglyph.altglyphdef.altglyphitem.animatecolor.animatemotion.animatetransform.circle.clippath.defs.desc.ellipse.enterkeyhint.exportparts.filter.font.g.glyph.glyphref.hkern.image.inputmode.line.lineargradient.marker.mask.metadata.mpath.part.path.pattern.polygon.polyline.radialgradient.rect.stop.style.switch.symbol.text.textpath.title.tref.tspan.view.vkern`.split(`.`)),Ce=p([`feBlend`,`feColorMatrix`,`feComponentTransfer`,`feComposite`,`feConvolveMatrix`,`feDiffuseLighting`,`feDisplacementMap`,`feDistantLight`,`feDropShadow`,`feFlood`,`feFuncA`,`feFuncB`,`feFuncG`,`feFuncR`,`feGaussianBlur`,`feImage`,`feMerge`,`feMergeNode`,`feMorphology`,`feOffset`,`fePointLight`,`feSpecularLighting`,`feSpotLight`,`feTile`,`feTurbulence`]),we=p([`animate`,`color-profile`,`cursor`,`discard`,`font-face`,`font-face-format`,`font-face-name`,`font-face-src`,`font-face-uri`,`foreignobject`,`hatch`,`hatchpath`,`mesh`,`meshgradient`,`meshpatch`,`meshrow`,`missing-glyph`,`script`,`set`,`solidcolor`,`unknown`,`use`]),Te=p(/* @__PURE__ */ `math.menclose.merror.mfenced.mfrac.mglyph.mi.mlabeledtr.mmultiscripts.mn.mo.mover.mpadded.mphantom.mroot.mrow.ms.mspace.msqrt.mstyle.msub.msup.msubsup.mtable.mtd.mtext.mtr.munder.munderover.mprescripts`.split(`.`)),Ee=p([`maction`,`maligngroup`,`malignmark`,`mlongdiv`,`mscarries`,`mscarry`,`msgroup`,`mstack`,`msline`,`msrow`,`semantics`,`annotation`,`annotation-xml`,`mprescripts`,`none`]),De=p([`#text`]),Oe=p(/* @__PURE__ */ `accept.action.align.alt.autocapitalize.autocomplete.autopictureinpicture.autoplay.background.bgcolor.border.capture.cellpadding.cellspacing.checked.cite.class.clear.color.cols.colspan.command.commandfor.controls.controlslist.coords.crossorigin.datetime.decoding.default.dir.disabled.disablepictureinpicture.disableremoteplayback.download.draggable.enctype.enterkeyhint.exportparts.face.for.headers.height.hidden.high.href.hreflang.id.inert.inputmode.integrity.ismap.kind.label.lang.list.loading.loop.low.max.maxlength.media.method.min.minlength.multiple.muted.name.nonce.noshade.novalidate.nowrap.open.optimum.part.pattern.placeholder.playsinline.popover.popovertarget.popovertargetaction.poster.preload.pubdate.radiogroup.readonly.rel.required.rev.reversed.role.rows.rowspan.spellcheck.scope.selected.shape.size.sizes.slot.span.srclang.start.src.srcset.step.style.summary.tabindex.title.translate.type.usemap.valign.value.width.wrap.xmlns`.split(`.`)),ke=p(/* @__PURE__ */ `accent-height.accumulate.additive.alignment-baseline.amplitude.ascent.attributename.attributetype.azimuth.basefrequency.baseline-shift.begin.bias.by.class.clip.clippathunits.clip-path.clip-rule.color.color-interpolation.color-interpolation-filters.color-profile.color-rendering.cx.cy.d.dx.dy.diffuseconstant.direction.display.divisor.dominant-baseline.dur.edgemode.elevation.end.exponent.fill.fill-opacity.fill-rule.filter.filterunits.flood-color.flood-opacity.font-family.font-size.font-size-adjust.font-stretch.font-style.font-variant.font-weight.fx.fy.g1.g2.glyph-name.glyphref.gradientunits.gradienttransform.height.href.id.image-rendering.in.in2.intercept.k.k1.k2.k3.k4.kerning.keypoints.keysplines.keytimes.lang.lengthadjust.letter-spacing.kernelmatrix.kernelunitlength.lighting-color.local.marker-end.marker-mid.marker-start.markerheight.markerunits.markerwidth.maskcontentunits.maskunits.max.mask.mask-type.media.method.mode.min.name.numoctaves.offset.operator.opacity.order.orient.orientation.origin.overflow.paint-order.path.pathlength.patterncontentunits.patterntransform.patternunits.pointer-events.points.preservealpha.preserveaspectratio.primitiveunits.r.rx.ry.radius.refx.refy.repeatcount.repeatdur.restart.result.rotate.scale.seed.shape-rendering.slope.specularconstant.specularexponent.spreadmethod.startoffset.stddeviation.stitchtiles.stop-color.stop-opacity.stroke-dasharray.stroke-dashoffset.stroke-linecap.stroke-linejoin.stroke-miterlimit.stroke-opacity.stroke.stroke-width.style.surfacescale.systemlanguage.tabindex.tablevalues.targetx.targety.transform.transform-origin.text-anchor.text-decoration.text-orientation.text-rendering.textlength.type.u1.u2.unicode.values.vector-effect.viewbox.visibility.version.vert-adv-y.vert-origin-x.vert-origin-y.width.word-spacing.wrap.writing-mode.xchannelselector.ychannelselector.x.x1.x2.xmlns.y.y1.y2.z.zoomandpan`.split(`.`)),Ae=p(/* @__PURE__ */ `accent.accentunder.align.bevelled.close.columnalign.columnlines.columnspacing.columnspan.denomalign.depth.dir.display.displaystyle.encoding.fence.frame.height.href.id.largeop.length.linethickness.lquote.lspace.mathbackground.mathcolor.mathsize.mathvariant.maxsize.minsize.movablelimits.notation.numalign.open.rowalign.rowlines.rowspacing.rowspan.rspace.rquote.scriptlevel.scriptminsize.scriptsizemultiplier.selection.separator.separators.stretchy.subscriptshift.supscriptshift.symmetric.voffset.width.xmlns`.split(`.`)),je=p([`xlink:href`,`xml:id`,`xlink:title`,`xml:space`,`xmlns:xlink`]),Me=m(/{{[\w\W]*|^[\w\W]*}}/g),Ne=m(/<%[\w\W]*|^[\w\W]*%>/g),Pe=m(/\${[\w\W]*/g),Fe=m(/^data-[\-\w.\u00B7-\uFFFF]+$/),Ie=m(/^aria-[\-\w]+$/),Le=m(/^(?:(?:(?:f|ht)tps?|mailto|tel|callto|sms|cid|xmpp|matrix):|[^a-z]|[a-z+.\-]+(?:[^a-z+.\-:]|$))/i),Re=m(/^(?:\w+script|data):/i),ze=m(/[\u0000-\u0020\u00A0\u1680\u180E\u2000-\u2029\u205F\u3000]/g),Be=m(/^html$/i),Ve=m(/^[a-z][.\w]*(-[.\w]+)+$/i),He=m(/<[/\w!]/g),Ue=m(/<[/\w]/g),We=m(/<\/no(script|embed|frames)/i),Ge=m(/\/>/i),j={element:1,attribute:2,text:3,cdataSection:4,entityReference:5,entityNode:6,processingInstruction:7,comment:8,document:9,documentType:10,documentFragment:11,notation:12},Ke=p(O({},[`style`,`script`,`xmp`,`iframe`,`noembed`,`noframes`,`plaintext`,`noscript`])),qe=function(){return typeof window>`u`?null:window},Je=function(e,t){if(typeof e!=`object`||typeof e.createPolicy!=`function`)return null;let n=null,r=`data-tt-policy-suffix`;t&&t.hasAttribute(r)&&(n=t.getAttribute(r));let i=`dompurify`+(n?`#`+n:``);try{return e.createPolicy(i,{createHTML(e){return e},createScriptURL(e){return e}})}catch(e){return console.warn(`TrustedTypes policy `+i+` could not be created.`),null}},Ye=function(){return{afterSanitizeAttributes:[],afterSanitizeElements:[],afterSanitizeShadowDOM:[],beforeSanitizeAttributes:[],beforeSanitizeElements:[],beforeSanitizeShadowDOM:[],uponSanitizeAttribute:[],uponSanitizeElement:[],uponSanitizeShadowNode:[]}},M=function(e,t,n,r){return S(e,t)&&v(e[t])?O(r.base?k(r.base):{},e[t],r.transform):n},Xe=function(e,t,n){let r=S(e,t)?e[t]:void 0;return r&&typeof r==`object`?k(r):n()};function Ze(){let e=arguments.length>0&&arguments[0]!==void 0?arguments[0]:qe(),t=e=>Ze(e);if(t.version=`3.4.17`,t.removed=[],!e||!e.document||e.document.nodeType!==j.document||!e.Element)return t.isSupported=!1,t;let n=e.document,r=n,i=r.currentScript;e.DocumentFragment;let a=e.HTMLTemplateElement,o=e.Node,s=e.Element,l=e.NodeFilter;e.NamedNodeMap===void 0&&(e.NamedNodeMap||e.MozNamedAttrMap),e.HTMLFormElement;let u=e.DOMParser,d=e.trustedTypes,f=s.prototype,ee=A(f,`cloneNode`),g=A(f,`remove`),te=A(f,`removeAttributeNode`),he=A(f,`nextSibling`),b=A(f,`childNodes`),x=A(f,`parentNode`),ge=A(f,`shadowRoot`),C=A(f,`attributes`),E=o&&o.prototype?A(o.prototype,`nodeType`):null,D=o&&o.prototype?A(o.prototype,`nodeName`):null,_e=o&&o.prototype?A(o.prototype,`ownerDocument`):null,N=function(e){return E?E(e):e.nodeType},Qe=function(e){return D?D(e):e.nodeName},$e=ye(f,`namespaceURI`),et=function(e){return $e?$e(e):e.namespaceURI};if(typeof a==`function`){let e=n.createElement(`template`);e.content&&e.content.ownerDocument&&(n=e.content.ownerDocument)}let P,F=``,tt,nt=!1,rt=0,it=function(){if(rt>0)throw T(`A configured TRUSTED_TYPES_POLICY callback (createHTML or createScriptURL) must not call DOMPurify.sanitize, as that causes infinite recursion. Do not pass a policy whose callbacks wrap DOMPurify as TRUSTED_TYPES_POLICY; see the "DOMPurify and Trusted Types" section of the README.`)},at=function(e){it(),rt++;try{return P.createHTML(e)}finally{rt--}},ot=function(e){it(),rt++;try{return P.createScriptURL(e)}finally{rt--}},st=function(){return nt||(tt=Je(d,i),nt=!0),tt},ct=n,lt=ct.implementation,ut=ct.createNodeIterator,dt=ct.createDocumentFragment,ft=ct.getElementsByTagName,pt=r.importNode,I=Ye();t.isSupported=typeof c==`function`&&typeof x==`function`&&lt&&lt.createHTMLDocument!==void 0;let mt=Me,ht=Ne,gt=Pe,_t=Fe,vt=Ie,yt=Re,bt=ze,xt=Ve,St=Le,L=null,Ct=O({},[...xe,...Se,...Ce,...Te,...De]),R=null,wt=O({},[...Oe,...ke,...Ae,...je]),z=Object.seal(h(null,{tagNameCheck:{writable:!0,configurable:!1,enumerable:!0,value:null},attributeNameCheck:{writable:!0,configurable:!1,enumerable:!0,value:null},allowCustomizedBuiltInElements:{writable:!0,configurable:!1,enumerable:!0,value:!1}})),Tt=null,Et=null,B=Object.seal(h(null,{tagCheck:{writable:!0,configurable:!1,enumerable:!0,value:null},attributeCheck:{writable:!0,configurable:!1,enumerable:!0,value:null}})),Dt=!0,Ot=!0,kt=!1,At=!0,V=!1,H=!0,U=!1,jt=!1,Mt=null,Nt=null,Pt=!1,W=!1,Ft=!1,It=!1,Lt=!0,Rt=!1,zt=`user-content-`,Bt=!0,Vt=!1,G=null,K={},q=null,Ht=O({},/* @__PURE__ */ `annotation-xml.audio.colgroup.desc.foreignobject.head.iframe.math.mi.mn.mo.ms.mtext.noembed.noframes.noscript.plaintext.script.selectedcontent.style.svg.template.thead.title.video.xmp`.split(`.`)),Ut=null,Wt=O({},[`audio`,`video`,`img`,`source`,`image`,`track`]),Gt=null,Kt=O({},[`alt`,`class`,`for`,`id`,`label`,`name`,`pattern`,`placeholder`,`role`,`summary`,`title`,`value`,`style`,`xmlns`]),qt=`http://www.w3.org/1998/Math/MathML`,Jt=`http://www.w3.org/2000/svg`,J=`http://www.w3.org/1999/xhtml`,Yt=J,Xt=!1,Zt=null,Qt=O({},[qt,Jt,J],ue),$t=p([`mi`,`mo`,`mn`,`ms`,`mtext`]),en=O({},$t),tn=p([`annotation-xml`]),nn=O({},tn),rn=O({},[`title`,`style`,`font`,`a`,`script`]),an=null,on=[`application/xhtml+xml`,`text/html`],Y=null,sn=null,cn=n.createElement(`form`),ln=function(e){return e instanceof RegExp||e instanceof Function},un=function(){let e=arguments.length>0&&arguments[0]!==void 0?arguments[0]:{};if(sn&&sn===e)return;(!e||typeof e!=`object`)&&(e={}),e=k(e),an=on.indexOf(e.PARSER_MEDIA_TYPE)===-1?`text/html`:e.PARSER_MEDIA_TYPE,Y=an===`application/xhtml+xml`?ue:y,L=M(e,`ALLOWED_TAGS`,Ct,{transform:Y}),R=M(e,`ALLOWED_ATTR`,wt,{transform:Y}),Zt=M(e,`ALLOWED_NAMESPACES`,Qt,{transform:ue}),Gt=M(e,`ADD_URI_SAFE_ATTR`,Kt,{transform:Y,base:Kt}),Ut=M(e,`ADD_DATA_URI_TAGS`,Wt,{transform:Y,base:Wt}),q=M(e,`FORBID_CONTENTS`,Ht,{transform:Y}),Tt=M(e,`FORBID_TAGS`,k({}),{transform:Y}),Et=M(e,`FORBID_ATTR`,k({}),{transform:Y}),K=S(e,`USE_PROFILES`)?e.USE_PROFILES&&typeof e.USE_PROFILES==`object`?k(e.USE_PROFILES):e.USE_PROFILES:!1,Dt=e.ALLOW_ARIA_ATTR!==!1,Ot=e.ALLOW_DATA_ATTR!==!1,kt=e.ALLOW_UNKNOWN_PROTOCOLS||!1,At=e.ALLOW_SELF_CLOSE_IN_ATTR!==!1,V=e.SAFE_FOR_TEMPLATES||!1,H=e.SAFE_FOR_XML!==!1,U=e.WHOLE_DOCUMENT||!1,W=e.RETURN_DOM||!1,Ft=e.RETURN_DOM_FRAGMENT||!1,It=e.RETURN_TRUSTED_TYPE||!1,Pt=e.FORCE_BODY||!1,Lt=e.SANITIZE_DOM!==!1,Rt=e.SANITIZE_NAMED_PROPS||!1,Bt=e.KEEP_CONTENT!==!1,Vt=e.IN_PLACE||!1,St=be(e.ALLOWED_URI_REGEXP)?e.ALLOWED_URI_REGEXP:Le,Yt=typeof e.NAMESPACE==`string`?e.NAMESPACE:J,en=Xe(e,`MATHML_TEXT_INTEGRATION_POINTS`,()=>O({},$t)),nn=Xe(e,`HTML_INTEGRATION_POINTS`,()=>O({},tn));let t=Xe(e,`CUSTOM_ELEMENT_HANDLING`,()=>h(null));if(z=h(null),S(t,`tagNameCheck`)&&ln(t.tagNameCheck)&&(z.tagNameCheck=t.tagNameCheck),S(t,`attributeNameCheck`)&&ln(t.attributeNameCheck)&&(z.attributeNameCheck=t.attributeNameCheck),S(t,`allowCustomizedBuiltInElements`)&&typeof t.allowCustomizedBuiltInElements==`boolean`&&(z.allowCustomizedBuiltInElements=t.allowCustomizedBuiltInElements),m(z),V&&(Ot=!1),Ft&&(W=!0),K&&(L=O({},De),R=h(null),K.html===!0&&(O(L,xe),O(R,Oe)),K.svg===!0&&(O(L,Se),O(R,ke),O(R,je)),K.svgFilters===!0&&(O(L,Ce),O(R,ke),O(R,je)),K.mathMl===!0&&(O(L,Te),O(R,Ae),O(R,je))),B.tagCheck=null,B.attributeCheck=null,S(e,`ADD_TAGS`)&&(typeof e.ADD_TAGS==`function`?B.tagCheck=e.ADD_TAGS:v(e.ADD_TAGS)&&(L===Ct&&(L=k(L)),O(L,e.ADD_TAGS,Y))),S(e,`ADD_ATTR`)&&(typeof e.ADD_ATTR==`function`?B.attributeCheck=e.ADD_ATTR:v(e.ADD_ATTR)&&(R===wt&&(R=k(R)),O(R,e.ADD_ATTR,Y))),S(e,`ADD_FORBID_CONTENTS`)&&v(e.ADD_FORBID_CONTENTS)&&(q===Ht&&(q=k(q)),O(q,e.ADD_FORBID_CONTENTS,Y)),Bt&&(L[`#text`]=!0),U&&O(L,[`html`,`head`,`body`]),L.table&&(O(L,[`tbody`]),delete Tt.tbody),e.TRUSTED_TYPES_POLICY){if(typeof e.TRUSTED_TYPES_POLICY.createHTML!=`function`)throw T(`TRUSTED_TYPES_POLICY configuration option must provide a "createHTML" hook.`);if(typeof e.TRUSTED_TYPES_POLICY.createScriptURL!=`function`)throw T(`TRUSTED_TYPES_POLICY configuration option must provide a "createScriptURL" hook.`);let t=P;P=e.TRUSTED_TYPES_POLICY;try{F=at(``)}catch(e){throw P=t,e}}else e.TRUSTED_TYPES_POLICY===null?(P=void 0,F=``):(P===void 0&&(P=st()),P&&typeof F==`string`&&(F=at(``)));p&&p(e),sn=e},dn=O({},[...Se,...Ce,...we]),fn=O({},[...Te,...Ee]),pn=function(e,t,n){return t.namespaceURI===J?e===`svg`:t.namespaceURI===qt?e===`svg`&&(n===`annotation-xml`||en[n]):!!dn[e]},mn=function(e,t,n){return t.namespaceURI===J?e===`math`:t.namespaceURI===Jt?e===`math`&&nn[n]:!!fn[e]},hn=function(e,t,n){return t.namespaceURI===Jt&&!nn[n]||t.namespaceURI===qt&&!en[n]?!1:!fn[e]&&(rn[e]||!dn[e])},gn=function(e){let t=et(e),n=y(Qe(e)),r=x(e),i,a;return r&&N(r)===j.element?(i={namespaceURI:et(r)},a=y(Qe(r))):(i={namespaceURI:Yt},a=`template`),Zt[t]?t===Jt?pn(n,i,a):t===qt?mn(n,i,a):t===J?hn(n,i,a):!!(an===`application/xhtml+xml`&&Zt[t]):!1},X=function(e){ie(t.removed,{element:e});try{x(e).removeChild(e)}catch(t){if(g(e),!x(e))throw T(`a node selected for removal could not be detached from its tree and cannot be safely returned; refusing to sanitize in place`)}},_n=function(e,t,n){try{te(e,t)}catch(t){try{e.removeAttribute(n)}catch(e){}}},vn=function(e){Sn(e);let t=b(e);t&&_(ae(t),e=>{try{g(e)}catch(e){}});let n=N(e)===j.element?C(e):null;if(n)for(let t=n.length-1;t>=0;--t){let r=n[t],i=r&&r.name;typeof i==`string`&&_n(e,r,i)}},yn=function(e,n,r){if(!r)try{r=n.getAttributeNode(e)}catch(e){r=null}ie(t.removed,{attribute:r||null,from:n});try{r?te(n,r):n.removeAttribute(e)}catch(t){try{n.removeAttribute(e)}catch(e){}}if(e===`is`){if(W||Ft)try{X(n)}catch(e){}else try{n.setAttribute(e,``)}catch(e){}}},bn=function(e){let t=C(e);if(t)for(let n=t.length-1;n>=0;--n){let r=t[n],i=r&&r.name;typeof i!=`string`||R[Y(i)]||_n(e,r,i)}},xn=function(e,t){let n=arguments.length>2&&arguments[2]!==void 0&&arguments[2],r=[e];for(;r.length>0;){let e=r.pop();if(t(e)===!1)continue;if(n&&N(e)===j.element){let t=ge(e);Z(t)&&r.push(t)}let i=b(e);if(i)for(let e=i.length-1;e>=0;--e)r.push(i[e])}},Sn=function(e){xn(e,e=>{N(e)===j.element&&bn(e)})},Cn=function(e){let t=[];return xn(e,e=>{t.push(e)},!0),t},wn=function(e,t){let n=se();_(Cn(e),e=>{N(e)===j.element&&ce(n,e)}),_(t,e=>{N(e)===j.element&&!le(n,e)&&bn(e)})},Tn=function(e,n){let r=!1;return _(t.removed,t=>{t.element&&(r=r||t.element===e,Sn(t.element))}),wn(e,n),r},En=function(e,t){let n=G,r=null,i=()=>(r||(r=se(),_(t,e=>{ce(r,e)})),r);for(let t=0;;t++){let r=Cn(e),a=[e],o=!1;if(_(r,e=>{N(e)===j.documentFragment?ie(a,e):!o&&!le(n,e)&&(o=le(i(),e))}),!o)return;if(t>=8)throw T(`the tree kept changing during in-place sanitization; refusing to return it`);_(a,(t,n)=>{Dn(t,n>0,e,i())})}},Dn=function(e,t,n,r){let i=Mn(e),a;for(;a=i.nextNode();)le(r,a)&&!le(G,a)&&(t&&Q(I.uponSanitizeShadowNode,a,null),Hn(a,n),Yn(a,n),Z(a.content)&&Xn(a.content))},On=function(e){G&&ce(G,e)},kn=function(e,t){return H?e===`patchsrc`||e===`for`&&t!==`label`&&t!==`output`:!1},An=function(e){H&&xn(e,e=>{let t=N(e);if(t===j.processingInstruction||t===j.comment&&w(Ue,e.data)){try{g(e)}catch(e){}return!1}if(t===j.element){let t=e,n=Y(Qe(e));try{t.hasAttribute&&t.hasAttribute(`patchsrc`)&&t.removeAttribute(`patchsrc`),t.hasAttribute&&t.hasAttribute(`for`)&&kn(`for`,n)&&t.removeAttribute(`for`)}catch(e){}}return!0})},jn=function(e){let t=null,r=null;if(Pt)e=`<remove></remove>`+e;else{let t=de(e,/^[\r\n\t ]+/);r=t&&t[0]}an===`application/xhtml+xml`&&Yt===J&&(e=`<html xmlns="http://www.w3.org/1999/xhtml"><head></head><body>`+e+`</body></html>`);let i=P?at(e):e;if(Yt===J)try{t=new u().parseFromString(i,an)}catch(e){}if(!t||!t.documentElement){t=lt.createDocument(Yt,`template`,null);try{t.documentElement.innerHTML=Xt?F:i}catch(e){}}let a=t.body||t.documentElement;return e&&r&&a.insertBefore(n.createTextNode(r),a.childNodes[0]||null),Yt===J?ft.call(t,U?`html`:`body`)[0]:U?t.documentElement:a},Mn=function(e){let t=_e?_e(e):e.ownerDocument;return ut.call(t||e,e,l.SHOW_ELEMENT|l.SHOW_COMMENT|l.SHOW_TEXT|l.SHOW_PROCESSING_INSTRUCTION|l.SHOW_CDATA_SECTION,null)},Nn=function(e){return e=fe(e,mt,` `),e=fe(e,ht,` `),e=fe(e,gt,` `),e},Pn=function(e){var t;Fn(e);let n=(t=e.querySelectorAll)==null?void 0:t.call(e,`template`);n&&_(n,e=>{Z(e.content)&&Pn(e.content)})},Fn=function(e){e.normalize();let t=_e?_e(e):e.ownerDocument,n=ut.call(t||e,e,l.SHOW_TEXT|l.SHOW_COMMENT|l.SHOW_CDATA_SECTION|l.SHOW_PROCESSING_INSTRUCTION,null),r=n.nextNode();for(;r;)r.data=Nn(r.data),r=n.nextNode()},In=function(e){let t=D?D(e):null;return typeof t!=`string`||Y(t)!==`form`?!1:typeof e.nodeName!=`string`||typeof e.textContent!=`string`||typeof e.removeChild!=`function`||e.attributes!==C(e)||typeof e.removeAttribute!=`function`||typeof e.removeAttributeNode!=`function`||typeof e.getAttributeNode!=`function`||typeof e.setAttribute!=`function`||typeof e.namespaceURI!=`string`||typeof e.insertBefore!=`function`||typeof e.hasChildNodes!=`function`||e.nodeType!==E(e)||e.childNodes!==b(e)},Z=function(e){if(!E||typeof e!=`object`||!e)return!1;try{return E(e)===j.documentFragment}catch(e){return!1}},Ln=function(e){if(!E||typeof e!=`object`||!e)return!1;try{return typeof E(e)==`number`}catch(e){return!1}};function Q(e,n,r){e.length!==0&&_(e,e=>{e.call(t,n,r,sn)})}let Rn=function(e,t){return!!(H&&e.hasChildNodes()&&!Ln(e.firstElementChild)&&w(He,e.textContent)&&w(He,e.innerHTML)||H&&Ke[t]&&N(e)===j.element&&et(e)===J&&(Ln(e.firstElementChild)||typeof e.textContent==`string`&&w(He,e.textContent))||e.nodeType===j.processingInstruction||H&&e.nodeType===j.comment&&w(Ue,e.data))},zn=function(e,t){return e instanceof RegExp?w(e,t):e instanceof Function&&!!e(t,...[...arguments].slice(2))},Bn=function(e,t,n){if(!Tt[t]&&Gn(t)&&zn(z.tagNameCheck,t))return!1;if(Bt&&!q[t]&&!q[y(t)]){let t=x(e),r=b(e);if(r&&t){let i=r.length;for(let a=i-1;a>=0;--a){let i=e===n?ee(r[a],!0):r[a];t.insertBefore(i,he(e))}}}return X(e),!0},Vn=function(e,t,n,r){return e.length===0?t:t===n||t===r?k(t):t},$=function(e,t){return e===t||x(e)!==null?!1:(Vt&&Sn(e),!0)},Hn=function(e,n){if(On(e),Q(I.beforeSanitizeElements,e,null),$(e,n))return!0;if(In(e))return X(e),!0;let r=Y(Qe(e));if(L=Vn(I.uponSanitizeElement,L,Ct,Mt),Q(I.uponSanitizeElement,e,{tagName:r,allowedTags:L}),$(e,n))return!0;if(Rn(e,r))return X(e),!0;if(Tt[r]||!(B.tagCheck instanceof Function&&B.tagCheck(r))&&!L[r]){let t=Bn(e,r,n);return t===!1&&(Q(I.afterSanitizeElements,e,null),$(e,n))?!0:t}if(N(e)===j.element&&!gn(e)||(r===`noscript`||r===`noembed`||r===`noframes`)&&w(We,e.innerHTML))return X(e),!0;if(V&&e.nodeType===j.text){let n=Nn(e.textContent);e.textContent!==n&&(ie(t.removed,{element:e.cloneNode()}),e.textContent=n)}return Q(I.afterSanitizeElements,e,null),$(e,n)},Un=function(e,t,r){if(Et[t]||kn(t,e)||Lt&&(t===`id`||t===`name`)&&(r in n||r in cn))return!1;let i=R[t]||B.attributeCheck instanceof Function&&B.attributeCheck(t,e);return Ot&&w(_t,t)||Dt&&w(vt,t)?!0:i?Gt[t]||w(St,fe(r,bt,``))||(t===`src`||t===`xlink:href`||t===`href`)&&e!==`script`&&pe(r,`data:`)===0&&Ut[e]||kt&&!w(yt,fe(r,bt,``))?!0:!r:Gn(e)&&zn(z.tagNameCheck,e)&&zn(z.attributeNameCheck,t,e)||t===`is`&&z.allowCustomizedBuiltInElements&&zn(z.tagNameCheck,r)},Wn=O({},[`annotation-xml`,`color-profile`,`font-face`,`font-face-format`,`font-face-name`,`font-face-src`,`font-face-uri`,`missing-glyph`]),Gn=function(e){return!Wn[y(e)]&&w(xt,e)},Kn=function(e,t,n,r){if(P&&typeof d==`object`&&typeof d.getAttributeType==`function`&&!n)switch(d.getAttributeType(e,t)){case`TrustedHTML`:return at(r);case`TrustedScriptURL`:return ot(r)}return r},qn=function(e,t,n,r){try{return n?e.setAttributeNS(n,t,r):e.setAttribute(t,r),!In(e)||(X(e),!1)}catch(n){return yn(t,e),!1}},Jn=function(e,t){return H&&w(/((--!?|])>)|<\/(style|script|title|xmp|textarea|noscript|iframe|noembed|noframes)/i,t)?!0:y(e)===`attributename`&&de(t,`href`)!==null},Yn=function(e,n){if(Q(I.beforeSanitizeAttributes,e,null),$(e,n))return;let r=e.attributes;if(!r||In(e))return;R=Vn(I.uponSanitizeAttribute,R,wt,Nt);let i={attrName:``,attrValue:``,keepAttr:!0,allowedAttributes:R,forceKeepAttr:void 0},a=r.length,o=Y(e.nodeName);for(;a--;){let n=r[a],s=n.name,c=n.namespaceURI,l=n.value,u=Y(s),d=l,f=s===`value`?d:me(d),p=!1;i.attrName=u,i.attrValue=f,i.keepAttr=!0,i.forceKeepAttr=void 0,Q(I.uponSanitizeAttribute,e,i),f=i.attrValue,Rt&&(u===`id`||u===`name`)&&pe(f,zt)!==0&&(yn(s,e,n),f=zt+f,p=!0),Jn(s,f)?yn(s,e,n):i.forceKeepAttr||(i.keepAttr?!At&&w(Ge,f)?yn(s,e,n):(V&&(f=Nn(f)),Un(o,u,f)?(f=Kn(o,u,c,f),f!==d&&qn(e,s,c,f)&&p&&re(t.removed)):yn(s,e,n)):yn(s,e,n))}Q(I.afterSanitizeAttributes,e,null),$(e,n)},Xn=function(e){let t=null,n=Mn(e);for(Q(I.beforeSanitizeShadowDOM,e,null);t=n.nextNode();)if(Q(I.uponSanitizeShadowNode,t,null),Hn(t,e),Yn(t,e),Z(t.content)&&Xn(t.content),N(t)===j.element){let e=ge(t);Z(e)&&(Zn(e),Xn(e))}V&&Fn(e),Q(I.afterSanitizeShadowDOM,e,null)},Zn=function(e){let t=[{node:e,shadow:null}];for(;t.length>0;){let e=t.pop();if(e.shadow){Xn(e.shadow);continue}let n=e.node,r=N(n)===j.element,i=b(n);if(i)for(let e=i.length-1;e>=0;--e)t.push({node:i[e],shadow:null});if(r){let e=D?D(n):null;if(typeof e==`string`&&Y(e)===`template`){let e=n.content;Z(e)&&t.push({node:e,shadow:null})}}if(r){let e=ge(n);Z(e)&&t.push({node:null,shadow:e},{node:e,shadow:null})}}};return t.sanitize=function(e){let n=arguments.length>1&&arguments[1]!==void 0?arguments[1]:{},i=null,a=null,o=null,s=null;if(Xt=!e,Xt&&(e=`<!-->`),typeof e!=`string`&&!Ln(e)&&(e=ve(e),typeof e!=`string`))throw T(`dirty is not a string, aborting`);if(!t.isSupported)return e;jt?(L=Mt,R=Nt):un(n),(I.uponSanitizeElement.length>0||I.uponSanitizeAttribute.length>0)&&(L=k(L)),I.uponSanitizeAttribute.length>0&&(R=k(R)),t.removed=[];let c=Vt&&typeof e!=`string`&&Ln(e),l=[],u=G;if(c){An(e);let t=Qe(e);if(typeof t==`string`){let n=Y(t);if(!L[n]||Tt[n])throw vn(e),T(`root node is forbidden and cannot be sanitized in-place`)}if(In(e))throw vn(e),T(`root node is clobbered and cannot be sanitized in-place`);l=Cn(e),G=se()}else if(Ln(e))i=jn(`<!---->`),a=i.ownerDocument.importNode(e,!0),a.nodeType===j.element&&a.nodeName===`BODY`||a.nodeName===`HTML`?i=a:i.appendChild(a),Zn(i);else{if(!W&&!V&&!U&&e.indexOf(`<`)===-1)return P&&It?at(e):e;if(i=jn(e),!i)return W?null:It?F:``}i&&Pt&&X(i.firstChild);let d=c?e:i;try{c&&Zn(e);let t=Mn(d);for(;o=t.nextNode();)Hn(o,d),Yn(o,d),Z(o.content)&&Xn(o.content);c&&En(e,l)}catch(t){throw c&&(vn(e),Tn(e,l)),t}finally{G=u}if(c){if(Tn(e,l))throw T(`a node selected for removal could not be safely returned; refusing to sanitize in place`);return V&&Pn(e),e}if(W){if(V&&Pn(i),Ft)for(s=dt.call(i.ownerDocument);i.firstChild;)s.appendChild(i.firstChild);else s=i;return(R.shadowroot||R.shadowrootmode)&&(s=pt.call(r,s,!0)),s}let f=U?i.outerHTML:i.innerHTML;return U&&L[`!doctype`]&&i.ownerDocument&&i.ownerDocument.doctype&&i.ownerDocument.doctype.name&&w(Be,i.ownerDocument.doctype.name)&&(f=`<!DOCTYPE `+i.ownerDocument.doctype.name+`>
`+f),V&&(f=Nn(f)),P&&It?at(f):f},t.setConfig=function(){let e=arguments.length>0&&arguments[0]!==void 0?arguments[0]:{};un(e),jt=!0,Mt=L,Nt=R},t.clearConfig=function(){sn=null,jt=!1,Mt=null,Nt=null,P=tt,F=``},t.isValidAttribute=function(e,t,n){sn||un({});let r=Y(e),i=Y(t);return typeof n==`string`&&(Jn(t,n)||!At&&w(Ge,n))?!1:Un(r,i,n)},t.addHook=function(e,t){typeof t==`function`&&S(I,e)&&ie(I[e],t)},t.removeHook=function(e,t){if(S(I,e)){if(t!==void 0){let n=ne(I[e],t);return n===-1?void 0:oe(I[e],n,1)[0]}return re(I[e])}},t.removeHooks=function(e){S(I,e)&&(I[e]=[])},t.removeAllHooks=function(){I=Ye()},t}return Ze()});

;
/**
 * NukeViet Content Management System
 * @version 5.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2026 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

'use strict';

var nukeviet = nukeviet || {};
var nv_base_siteurl, nv_assets_dir, nv_lang_data, nv_lang_interface, nv_name_variable, nv_fc_variable, nv_lang_variable, nv_module_name, nv_func_name, nv_is_user, nv_area_admin, nv_my_ofs, nv_my_dst, nv_my_abbr, nv_cookie_prefix, nv_check_pass_mstime, theme_responsive, nv_safemode;
var OP = -1 != navigator.userAgent.indexOf("Opera"),
    IE = -1 != navigator.userAgent.indexOf("MSIE") && !OP,
    GK = -1 != navigator.userAgent.indexOf("Gecko"),
    SA = -1 != navigator.userAgent.indexOf("Safari"),
    DOM = document.getElementById,
    NS4 = document.layers,
    nv_mailfilter = /^(?:[\w\!\#\$\%\&\'\*\+\-\/\=\?\^\`\{\|\}\~]+\.)*[\w\!\#\$\%\&\'\*\+\-\/\=\?\^\`\{\|\}\~]+@(?:(?:(?:[a-zA-Z0-9_](?:[a-zA-Z0-9_\-](?!\.)){0,61}[a-zA-Z0-9_-]?\.)+[a-zA-Z0-9_](?:[a-zA-Z0-9_\-](?!$)){0,61}[a-zA-Z0-9_]?)|(?:\[(?:(?:[01]?\d{1,2}|2[0-4]\d|25[0-5])\.){3}(?:[01]?\d{1,2}|2[0-4]\d|25[0-5])\]))$/,
    nv_numcheck = /^([0-9])+$/,
    nv_namecheck = /^([a-zA-Z0-9_-])+$/,
    nv_uname_filter = /^([\p{L}\p{Mn}\p{Pd}'][\p{L}\p{Mn}\p{Pd}',\s]*)*$/u,
    nv_unicode_login_pattern = /^[\p{L}\p{Mn}0-9]+([\s]+[\p{L}\p{Mn}0-9]+)*$/u,
    nv_md5check = /^[a-z0-9]{32}$/,
    nv_imgexts = /^.+\.(jpg|gif|png|bmp)$/,
    nv_iChars = "!@#$%^&*()+=-[]\\';,./{}|\":<>?",
    nv_specialchars = /\$|,|@|#|~|`|\%|\*|\^|\&|\(|\)|\+|\=|\[|\-|\_|\]|\[|\}|\{|\;|\:|\'|\"|\<|\>|\?|\||\\|\!|\$|\./g,
    nv_old_Minute = -1,
    strHref = window.location.href,
    script_name,
    sn = strHref,
    query_string = "";

void 0 === nv_base_siteurl && (nv_base_siteurl = "/");
void 0 === nv_assets_dir && (nv_assets_dir = "assets");
void 0 === nv_lang_data && (nv_lang_data = "en");
void 0 === nv_lang_interface && (nv_lang_interface = "en");
void 0 === nv_name_variable && (nv_name_variable = "nv");
void 0 === nv_fc_variable && (nv_fc_variable = "op");
void 0 === nv_lang_variable && (nv_lang_variable = "language");
void 0 === nv_module_name && (nv_module_name = "");
void 0 === nv_func_name && (nv_func_name = "");
void 0 === nv_is_user && (nv_is_user = 0);
void 0 === nv_area_admin && (nv_area_admin = 0);
void 0 === nv_my_ofs && (nv_my_ofs = 7);
void 0 === nv_my_dst && (nv_my_dst = !1);
void 0 === nv_my_abbr && (nv_my_abbr = "ICT");
void 0 === nv_cookie_prefix && (nv_cookie_prefix = "nv4");
void 0 === nv_check_pass_mstime && (nv_check_pass_mstime = 1738E3);
void 0 === theme_responsive && (theme_responsive = 0);
void 0 === nv_safemode && (nv_safemode = 0);

-
1 < strHref.indexOf("?") && ([sn, query_string] = strHref.split("?"));

'undefined' == typeof script_name && (script_name = sn);

function nv_email_check(field_id) {
    return 7 <= field_id.value.length && nv_mailfilter.test(field_id.value)
}

function nv_num_check(field_id) {
    return 1 <= field_id.value.length && nv_numcheck.test(field_id.value)
}

function nv_name_check(field_id) {
    return "" != field_id.value && nv_namecheck.test(field_id.value)
}

function nv_md5_check(field_id) {
    return nv_md5check.test(field_id.value)
}

function nv_iChars_check(field_id) {
    for (var a = 0; a < field_id.value.length; a++)
        if (-1 != nv_iChars.indexOf(field_id.value.charAt(a))) return !0;
    return !1
}

function nv_iChars_Remove(str) {
    return str.replace(nv_specialchars, "");
}

function nv_setCookie(name, value, expiredays, secure, SameSite) {
    var a;
    expiredays = expiredays ? ((a = new Date).setDate(a.getDate() + expiredays), "; expires=" + a.toGMTString()) : "";
    secure = void 0 !== secure && secure ? "; secure" : "";
    SameSite = void 0 !== SameSite && ("Lax" == SameSite || "Strict" == SameSite || "None" == SameSite && "" != secure) ? "; SameSite=" + SameSite : "";
    document.cookie = name + "=" + encodeURIComponent(value) + expiredays + "; path=" + nv_base_siteurl + SameSite + secure
}

function nv_getCookie(name) {
    var cookie = " " + document.cookie,
        search = " " + name + "=",
        offset = 0,
        end = 0;
    return 0 < cookie.length && (offset = cookie.indexOf(search), -1 != offset) ? (offset += search.length, end = cookie.indexOf(";", offset), -1 == end && (end = cookie.length), decodeURIComponent(cookie.substring(offset, end))) : null
}

function nv_check_timezone() {
    var domainName = location.hostname,
        cookieName = nv_cookie_prefix + '_cltz',
        currentTime = new Date(),
        summerTime = new Date(Date.UTC(2005, 6, 30, 0, 0, 0, 0)),
        winterTime = new Date(Date.UTC(2005, 12, 30, 0, 0, 0, 0)),
        cookieVal;
    domainName = domainName.replace(/www\./g, "");
    domainName = /^([0-9a-z][0-9a-z-]+\.)+[a-z]{2,}$/i.test(domainName) ? "." + domainName : "";
    cookieVal = -summerTime.getTimezoneOffset() + "." + -winterTime.getTimezoneOffset() + "." + -currentTime.getTimezoneOffset() + "|" + nv_base_siteurl + "|" + domainName;
    rawurldecode(nv_getCookie(cookieName)) != cookieVal && nv_setCookie(cookieName, rawurlencode(cookieVal), 365, "https:" === location.protocol ? !0 : !1, "Strict")
}

function is_array(mixed_var) {
    return (mixed_var instanceof Array);
}

function strip_tags(str, allowed_tags) {
    var key = '',
        allowed = false,
        matches = [],
        allowed_array = [],
        allowed_tag = '',
        i = 0,
        k = '',
        html = '';
    var replacer = function(search, replace, str) {
        return str.split(search).join(replace);
    };
    // Build allowes tags associative array
    if (allowed_tags) {
        allowed_array = allowed_tags.match(/([a-zA-Z0-9]+)/gi);
    }

    str += '';

    // Match tags
    matches = str.match(/(<\/?[\S][^>]*>)/gi);

    // Go through all HTML tags
    for (key in matches) {
        if (isNaN(key)) {
            // IE7 Hack
            continue;
        }

        // Save HTML tag
        html = matches[key].toString();

        // Is tag not in allowed list ? Remove from str !
        allowed = false;

        // Go through all allowed tags
        for (k in allowed_array) {
            // Init
            allowed_tag = allowed_array[k];
            i = -1;

            if (i != 0) {
                i = html.toLowerCase().indexOf('<' + allowed_tag + '>');
            }
            if (i != 0) {
                i = html.toLowerCase().indexOf('<' + allowed_tag + ' ');
            }
            if (i != 0) {
                i = html.toLowerCase().indexOf('</' + allowed_tag);
            }

            // Determine
            if (i == 0) {
                allowed = true;
                break;
            }
        }

        if (!allowed) {
            str = replacer(html, "", str);
            // Custom replace. No regexing
        }
    }

    return str;
}

// trim(' Kevin van Zonneveld ');
function trim(str, charlist) {
    var whitespace,
        l = 0,
        i = 0;

    str += '';

    if (!charlist) {
        whitespace = " \n\r\t\f\x0b\xa0\u2000\u2001\u2002\u2003\u2004\u2005\u2006\u2007\u2008\u2009\u200a\u200b\u2028\u2029\u3000";
    } else {
        charlist += '';
        whitespace = charlist.replace(/([\[\]\(\)\.\?\/\*\{\}\+\$\^\:])/g, '$1');
    }

    l = str.length;
    for (i = 0; i < l; i++) {
        if (whitespace.indexOf(str.charAt(i)) === -1) {
            str = str.substring(i);
            break;
        }
    }

    l = str.length;
    for (i = l - 1; i >= 0; i--) {
        if (whitespace.indexOf(str.charAt(i)) === -1) {
            str = str.substring(0, i + 1);
            break;
        }
    }

    return whitespace.indexOf(str.charAt(0)) === -1 ? str : '';
}

// rawurlencode('Kevin van Zonneveld!'); = > 'Kevin%20van%20Zonneveld%21'
function rawurlencode(str) {
    str = (str + '').toString();
    return encodeURIComponent(str).replace(/!/g, '%21').replace(/'/g, '%27').replace(/\(/g, '%28').replace(/\)/g, '%29').replace(/\*/g, '%2A');
}

// rawurldecode('Kevin+van+Zonneveld%21'); = > 'Kevin+van+Zonneveld!'
function rawurldecode(str) {
    return decodeURIComponent(str);
}

function is_numeric(mixed_var) {
    return !isNaN(mixed_var);
}

function intval(mixed_var, base) {
    let type = typeof(mixed_var);

    if (type === 'boolean') {
        return (mixed_var) ? 1 : 0;
    } else if (type === 'string') {
        let tmp = parseInt(mixed_var, base || 10);
        return (isNaN(tmp) || !isFinite(tmp)) ? 0 : tmp;
    } else if (type === 'number' && isFinite(mixed_var)) {
        return Math.floor(mixed_var);
    } else {
        return 0;
    }
}

/**
 * This function is same as PHP's nl2br() with default parameters.
 *
 * @param {string} str Input text
 * @param {boolean} replaceMode Use replace instead of insert
 * @param {boolean} isXhtml Use XHTML
 * @return {string} Filtered text
 */
function nl2br(str, replaceMode, isXhtml) {
    var breakTag = (isXhtml) ? '<br />' : '<br>';
    var replaceStr = (replaceMode) ? '$1' + breakTag : '$1' + breakTag + '$2';
    return (str + '').replace(/([^>\r\n]?)(\r\n|\n\r|\r|\n)/g, replaceStr);
}

/**
 * This function inverses text from PHP's nl2br() with default parameters.
 *
 * @param {string} str Input text
 * @param {boolean} replaceMode Use replace instead of insert
 * @return {string} Filtered text
 */
function br2nl(str, replaceMode) {
    var replaceStr = (replaceMode) ? "\n" : '';
    // Includes <br>, <BR>, <br />, </br>
    return (str + '').replace(/<\s*\/?br\s*[\/]?>/gi, replaceStr);
}

function nv_is_dst() {
    var now = new Date();
    var dst_start = new Date();
    var dst_end = new Date();
    // Set dst start to 2AM 2nd Sunday of March
    dst_start.setMonth(2);
    // March
    dst_start.setDate(1);
    // 1st
    dst_start.setHours(2);
    dst_start.setMinutes(0);
    dst_start.setSeconds(0);
    // 2AM
    // Need to be on first Sunday
    if (dst_start.getDay())
        dst_start.setDate(dst_start.getDate() + (7 - dst_start.getDay()));
    // Set to second Sunday
    dst_start.setDate(dst_start.getDate() + 7);
    // Set dst end to 2AM 1st Sunday of November
    dst_end.setMonth(10);
    dst_end.setDate(1);
    dst_end.setHours(2);
    dst_end.setMinutes(0);
    dst_end.setSeconds(0);
    // 2AM
    // Need to be on first Sunday
    if (dst_end.getDay())
        dst_end.setDate(dst_end.getDate() + (7 - dst_end.getDay()));
    return (now > dst_start && now < dst_end);
}

/**
 * @param {string} format
 * @param {Date} date
 * @returns
 */
function nv_format_date(format, date = new Date()) {
    const replacements = {
        'Y': date.getFullYear(),
        'y': String(date.getFullYear()).slice(-2),
        'm': String(date.getMonth() + 1).padStart(2, '0'),
        'n': date.getMonth() + 1,
        'F': nv_aryMonth[date.getMonth()],
        'M': nv_aryMS[date.getMonth()],
        'd': String(date.getDate()).padStart(2, '0'),
        'j': date.getDate(),
        'l': nv_aryDayName[date.getDay()],
        'D': nv_aryDayNS[date.getDay()],
        'H': String(date.getHours()).padStart(2, '0'),
        'G': date.getHours(),
        'h': String(date.getHours() % 12 || 12).padStart(2, '0'),
        'g': date.getHours() % 12 || 12,
        'A': date.getHours() >= 12 ? nv_js_pm.toUpperCase() : nv_js_am.toUpperCase(),
        'a': date.getHours() >= 12 ? nv_js_pm.toLowerCase() : nv_js_am.toLowerCase(),
        'i': String(date.getMinutes()).padStart(2, '0'),
        's': String(date.getSeconds()).padStart(2, '0'),
    };

    return format.replace(/\\?([YymnFdjlDGHgAais])/g, (match, key) => {
        return replacements[key] !== undefined ? replacements[key] : key;
    });
}

function nv_checkAll(oForm, cbName, caName, check_value) {
    if (typeof oForm == 'undefined' || typeof oForm[cbName] == 'undefined') {
        return false;
    }
    if (oForm[cbName].length) {
        for (var i = 0; i < oForm[cbName].length; i++) {
            oForm[cbName][i].checked = check_value;
        }
    } else {
        oForm[cbName].checked = check_value;
    }

    if (oForm[caName].length) {
        for (var j = 0; j < oForm[caName].length; j++) {
            oForm[caName][j].checked = check_value;
        }
    } else {
        oForm[caName].checked = check_value;
    }
}

function nv_UncheckAll(oForm, cbName, caName, check_value) {
    if (typeof oForm == 'undefined' || typeof oForm[cbName] == 'undefined') {
        return false;
    }
    var ts = 0;

    if (oForm[cbName].length) {
        for (var i = 0; i < oForm[cbName].length; i++) {
            if (oForm[cbName][i].checked != check_value) {
                ts = 1;
                break;
            }
        }
    }

    var chck = false;
    if (ts == 0) {
        chck = check_value;
    }

    if (oForm[caName].length) {
        for (var j = 0; j < oForm[caName].length; j++) {
            oForm[caName][j].checked = chck;
        }
    } else {
        oForm[caName].checked = chck;
    }
}

function nv_set_disable_false(sid) {
    if (document.getElementById(sid)) {
        var sd = document.getElementById(sid);
        sd.disabled = false;
    }

}

function nv_settimeout_disable(sid, tm) {
    var sd = document.getElementById(sid);
    sd.disabled = true;
    var nv_timer = setTimeout('nv_set_disable_false("' + sid + '")', tm);
    return nv_timer;
}

function nv_randomPassword(plength) {
    var chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890";
    var pass = "";
    for (var z = 0; z < plength; z++) {
        pass += chars.charAt(Math.floor(Math.random() * 62));
    }
    return pass;
}

function nv_urldecode_ajax(my_url, containerid) {
    my_url = rawurldecode(my_url);
    $("#" + containerid).load(my_url);
    return;
}

function nv_isExternal(url) {
    var host = window.location.hostname.toLowerCase(),
        regex = new RegExp('^(?:(?:f|ht)tp(?:s)?\:)?//(?:[^\@]+\@)?([^:/]+)', 'im'),
        match = url.match(regex),
        domain = ((match ? match[1].toString() : ((url.indexOf(':') < 0) ? host : ''))).toLowerCase();
    return domain != host
}

function nv_open_browse(theURL, winName, w, h, features) {
    w = Math.min(w, (screen.availWidth ? screen.availWidth : screen.width) - 64);
    h = Math.min(h, (screen.availHeight ? screen.availHeight : screen.height) - 64);
    var LeftPosition = (screen.width) ? (screen.width - w) / 2 : 0,
        TopPosition = (screen.height) ? (screen.height - h) / 2 : 0,
        settings = 'height=' + h + ',width=' + w + ',top=' + TopPosition + ',left=' + LeftPosition;
    if (features != '') {
        settings += ',' + features;
    }
    window.open(theURL, winName, settings).focus()
}

function nv_setIframeHeight(iframeId) {
    var ifDoc, ifRef = document.getElementById(iframeId);
    try {
        ifDoc = ifRef.contentWindow.document.documentElement;
    } catch (e) {
        try {
            ifDoc = ifRef.contentDocument.documentElement;
        } catch (ee) {}
    }
    if (ifDoc) {
        ifRef.height = 1;
        ifRef.height = ifDoc.scrollHeight;
    }
}

/**
 * @param {string} base64url - The Base64 URL encoded string to convert.
 * @returns {ArrayBuffer} The resulting ArrayBuffer.
 */
function base64UrlToArrayBuffer(base64url) {
    const base64 = base64url.replace(/-/g, '+').replace(/_/g, '/');
    const padding = base64.length % 4;
    if (padding) {
        base64.padEnd(base64.length + (4 - padding), '=');
    }
    const binaryString = atob(base64);
    const buffer = new ArrayBuffer(binaryString.length);
    const view = new Uint8Array(buffer);
    for (let i = 0; i < binaryString.length; i++) {
        view[i] = binaryString.charCodeAt(i);
    }
    return buffer;
}

/**
 * @param {ArrayBuffer} buffer - The ArrayBuffer to be converted.
 * @returns {string} The Base64 URL-safe encoded string.
 */
function arrayBufferToBase64Url(buffer) {
    return btoa(String.fromCharCode.apply(null, new Uint8Array(buffer)))
        .replace(/\+/g, "-")
        .replace(/\//g, "_")
        .replace(/=+$/, ""); // Loại bỏ padding
}

// Load multiliple js,css files
function getFiles(files, callback) {
    var progress = 0;
    files.forEach(function(fileurl) {
        var dtype = fileurl.substring(fileurl.lastIndexOf('.') + 1) == 'js' ? 'script' : 'text',
            attrs = "undefined" !== typeof site_nonce ? {
                'nonce': site_nonce
            } : {};
        $.ajax({
            url: fileurl,
            cache: true,
            dataType: dtype,
            scriptAttrs: attrs,
            success: function() {
                if (dtype == 'text') {
                    $("<link/>", {
                        rel: "stylesheet",
                        href: fileurl
                    }).appendTo("head")
                }
                if (++progress == files.length) {
                    if ("function" === typeof callback) {
                        callback()
                    }
                }
            }
        })
    })
}

/**
 * Tương đương html_entity_decode
 *
 * @param {String} html
 * @returns {String}
 */
function htmlEntityDecode(html) {
    const doc = new DOMParser().parseFromString(html, "text/html");
    return doc.documentElement.textContent;
}

/**
 * Kiểm tra xem trình duyệt có phải là In-App Browser hay không
 * Kiểm tra một cách tương đối
 *
 * @returns {Boolean}
 */
function isInAppBrowser() {
    const ua = navigator.userAgent.toLowerCase();
    const knownInAppIndicators = [
        "fbav", // Facebook
        "instagram",
        "line",
        "zalo",
        "tiktok",
        "messenger"
    ];

    // Kiểm tra các chuỗi đặc trưng trong UA
    const matchesKnownApp = knownInAppIndicators.some(indicator => ua.includes(indicator));

    // Kiểm tra Android WebView
    const isAndroidWebView =
    ua.includes("android") &&
    (ua.includes("wv") || ua.includes("version/") && ua.includes("chrome/") && ua.includes("safari/"));

    // Kiểm tra iOS WebView (không có từ "safari")
    const isIOSWebView =
    /iphone|ipad|ipod/.test(ua) &&
    !ua.includes("safari") &&
    !ua.includes("crios"); // loại trừ Chrome iOS

    // Một số WebView chặn window.open
    const blocksWindowOpen = typeof window.open !== "function";

    // Tổ hợp các yếu tố
    return matchesKnownApp || isAndroidWebView || isIOSWebView || blocksWindowOpen;
}

/**
 * Kiểm tra xem thiết bị có phải là Apple hay không
 * @returns {Boolean}
 */
function isAppleDevice() {
    try {
        const ua = typeof navigator !== 'undefined' ? (navigator.userAgent || '') : '';
        if (/iPhone|iPad|iPod/.test(ua)) return true;

        if (/Macintosh/.test(ua) && typeof navigator !== 'undefined' && navigator.maxTouchPoints > 1) {
            return true;
        }

        if (/Macintosh/.test(ua)) return true;

        return false;
    } catch (e) {
        return false;
    }
}

nv_check_timezone();

nukeviet.WebAuthnSupported = 'PublicKeyCredential' in window && 'credentials' in navigator && 'create' in navigator.credentials && 'get' in navigator.credentials;
nukeviet.cr = {};
nukeviet.turnstileIDs = [];
nukeviet.reCapIDs = [];

/**
 * Chiều rộng thanh cuộn của trình duyệt (px).
 *
 * @returns
 */
nukeviet.getScrollbarWidth = (() => {
    let cached = null;

    return (force) => {
        if (cached !== null && !force) {
            return cached;
        }
        if (!document.body) {
            return 0;
        }

        const outer = document.createElement('div');
        outer.style.cssText =
            'position:absolute;top:-9999px;left:-9999px;' +
            'width:100px;height:100px;overflow:scroll;' +
            'visibility:hidden;pointer-events:none;';
        outer.style.msOverflowStyle = 'scrollbar';

        document.body.appendChild(outer);
        cached = outer.offsetWidth - outer.clientWidth;
        outer.parentNode.removeChild(outer);

        return cached;
    };
})();

/**
 * Bề dày thanh cuộn của trình duyệt (px).
 *
 * @param {boolean} [force] Bỏ qua cache, đo lại
 * @returns {number}
 */
nukeviet.getScrollbarHeight = (() => {
    let cached = null;

    return (force) => {
        if (cached !== null && !force) {
            return cached;
        }
        if (!document.body) {
            return 0;
        }

        const outer = document.createElement('div');
        outer.style.cssText =
            'position:absolute;top:-9999px;left:-9999px;' +
            'width:100px;height:100px;overflow:scroll;' +
            'visibility:hidden;pointer-events:none;';
        outer.style.msOverflowStyle = 'scrollbar';

        document.body.appendChild(outer);
        cached = outer.offsetHeight - outer.clientHeight;
        outer.parentNode.removeChild(outer);

        return cached;
    };
})();

/**
 * Đo chiều cao thực của nội dung, loại bỏ ảnh hưởng của thanh cuộn
 * @returns {number} chiều cao (px) cần thiết để hiển thị hết nội dung, không cần cuộn
 */
nukeviet.getExactContentHeight = () => {
    const html = document.documentElement;
    const body = document.body;
    const prevOverflow = html.style.overflow;

    let height = 0;
    let hasHScroll = false;

    /**
     * Chỉ tác động lên <html> (scrolling element), không đụng vào <body>
     * để tránh làm thay đổi BFC / margin collapsing của nội dung
     */
    html.style.overflow = 'hidden';

    try {
        const cs = window.getComputedStyle(body);
        const margins = (parseFloat(cs.marginTop) || 0) + (parseFloat(cs.marginBottom) || 0);

        height = Math.max(
            body.scrollHeight,
            body.getBoundingClientRect().height
        ) + margins;

        hasHScroll = html.scrollWidth > html.clientWidth;
    } finally {
        html.style.overflow = prevOverflow;
    }

    if (hasHScroll) {
        height += nukeviet.getScrollbarHeight();
    }

    return Math.ceil(height);
};

// Ap dung trinh nghe thu dong cho touchstart
// https://web.dev/uses-passive-event-listeners/?utm_source=lighthouse&utm_medium=devtools
jQuery.event.special.touchstart = {
    setup: function(_, ns, handle) {
        this.addEventListener('touchstart', handle, {
            passive: !ns.includes('noPreventDefault')
        });
    }
};

/**
 * Tìm modal Bootstrap đang hiển thị trên cùng
 *
 * @returns
 */
function _getTopBsModal() {
    let modals = document.querySelectorAll('.modal');
    let topModal = null;
    let maxZIndex = 0;

    modals.forEach(modal => {
        if (window.getComputedStyle(modal).display === 'block') {
            let zIndex = parseInt(window.getComputedStyle(modal).zIndex, 10);
            if (zIndex > maxZIndex) {
                maxZIndex = zIndex;
                topModal = modal;
            }
        }
    });

    return topModal;
}

/**
 * Tắt lệnh ép focus vào modal Bootstrap đang mở. Cho phép focus vào các phần tử khác
 *
 * @param {String} forwhat - Từ cái gì
 * @returns
 */
function _offBsenforceFocus(forwhat) {
    if (
        (!window.jQuery || !$ || !$.fn || !($.fn.modal && $.fn.modal.Constructor && $.fn.modal.Constructor.VERSION)) ||
        (forwhat === 'cap' && document.body.classList.contains('cr-md-open')) ||
        (forwhat === 'md' && document.body.classList.contains('cr-cap-open'))
    ) {
        return;
    }
    let topModal = _getTopBsModal();
    if (topModal) {
        const bsVersion = parseInt($.fn.modal.Constructor.VERSION.substring(0, 1));
        if (bsVersion > 4) {
            const md = bootstrap.Modal.getInstance(topModal);
            md._focustrap.deactivate();
        } else {
            $(document).off('focusin.bs.modal');
        }
    }
}

/**
 * Bật lại lệnh ép focus vào modal Bootstrap đang mở
 *
 * @param {String} forwhat - Từ cái gì
 * @returns
 */
function _onBsenforceFocus(forwhat) {
    let topModal = _getTopBsModal();
    if (
        !topModal ||
        (!window.jQuery || !$ || !$.fn || !($.fn.modal && $.fn.modal.Constructor && $.fn.modal.Constructor.VERSION)) ||
        (forwhat === 'cap' && document.body.classList.contains('cr-md-open')) ||
        (forwhat === 'md' && document.body.classList.contains('cr-cap-open'))
    ) {
        return;
    }
    const bsVersion = parseInt($.fn.modal.Constructor.VERSION.substring(0, 1));
    if (bsVersion > 4) {
        const md = bootstrap.Modal.getInstance(topModal);
        md._focustrap.activate();
    } else {
        const md = $(topModal).data('bs.modal');
        md.enforceFocus();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Core default modal
    if (!document.getElementById('sitemodal')) {
        const body = document.body;
        const modal = document.createElement('div');
        modal.id = 'sitemodal';
        modal.classList.add('cr-md', 'cr-fade');
        modal.setAttribute('tabindex', '-1');
        modal.setAttribute('aria-labelledby', 'sitemodalLabel');
        modal.setAttribute('aria-hidden', 'true');
        modal.innerHTML = `<div class="cr-md-dialog">
            <div class="cr-md-content">
                <div class="cr-md-header">
                    <div class="cr-md-title" id="sitemodalLabel">&nbsp;</div>
                    <button type="button" class="cr-btn-close" data-cr-dismiss="modal" aria-label="${nukeviet.i18n.close}"></button>
                </div>
                <div class="cr-md-body"></div>
            </div>
        </div>`;
        body.appendChild(modal);
        nukeviet.cr.mdDb = {
            overflow: null,
            paddingRight: null,
            scroll: null,
            cb: null
        };

        // Đóng modal
        modal.querySelector('[data-cr-dismiss="modal"]').addEventListener('click', (e) => {
            e.preventDefault();

            const body = document.body;
            const modal = document.getElementById('sitemodal');
            const backdrop = document.querySelector('.cr-md-backdrop');

            body.classList.remove('cr-md-open');
            body.style.overflow = nukeviet.cr.mdDb.overflow;
            body.style.paddingRight = nukeviet.cr.mdDb.paddingRight;
            if (body.getAttribute('style') === '') {
                body.removeAttribute('style');
            }
            if (body.getAttribute('class') === '') {
                body.removeAttribute('class');
            }

            modal.classList.remove('cr-show');
            backdrop.classList.remove('cr-show');
            setTimeout(() => {
                modal.style.display = 'none';
                modal.removeAttribute('aria-modal');
                modal.setAttribute('aria-hidden', 'true');
                modal.querySelector('.cr-md-title').innerHTML = '';
                modal.querySelector('.cr-md-body').innerHTML = '';
                body.removeChild(backdrop);
                _onBsenforceFocus('md');
                if (nukeviet.cr.mdDb.cb) {
                    nukeviet.cr.mdDb.cb(modal);
                }
                nukeviet.cr.mdDb.cb = null;
            }, 150);
        });

        // Click ngoài modal
        modal.addEventListener('click', (event) => {
            const content = modal.querySelector('.cr-md-content');
            if (!modal.classList.contains('cr-md-static') && !content.contains(event.target) && !event.target.closest('.cr-md-content')) {
                modal.classList.add('cr-md-static');
                setTimeout(() => {
                    modal.classList.remove('cr-md-static');
                }, 310);
            }
        });

        // ESC để đóng modal
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && document.body.classList.contains('cr-md-open')) {
                const modal = document.getElementById('sitemodal');
                modal.querySelector('[data-cr-dismiss="modal"]').click();
            }
        });

        // Mở modal
        window.modalShow = (title, content, callback, closeCallback) => {
            const body = document.body;
            const modal = document.getElementById('sitemodal');
            if (body.classList.contains('cr-md-open')) {
                return;
            }

            const backdrop = document.createElement('div');
            backdrop.classList.add('cr-md-backdrop', 'cr-fade');
            body.append(backdrop);

            modal.querySelector('.cr-md-title').innerHTML = title;

            const mdBody = modal.querySelector('.cr-md-body');
            mdBody.innerHTML = content;
            mdBody.querySelectorAll('script').forEach(oldScript => {
                const newScript = document.createElement('script');
                if (oldScript.src) {
                    newScript.src = oldScript.src;
                } else {
                    newScript.textContent = oldScript.textContent;
                }
                oldScript.replaceWith(newScript);
            });

            modal.removeAttribute('aria-hidden');
            modal.setAttribute('aria-modal', 'true');
            modal.style.display = 'block';

            nukeviet.cr.mdDb.overflow = body.style.overflow;
            nukeviet.cr.mdDb.paddingRight = body.style.paddingRight;
            nukeviet.cr.mdDb.scroll = document.documentElement.scrollHeight > window.innerHeight;

            // Tạo độ trễ cho các transition
            setTimeout(() => {
                modal.classList.add('cr-show');
                backdrop.classList.add('cr-show');

                body.style.overflow = 'hidden';
                nukeviet.cr.mdDb.scroll && (body.style.paddingRight = nukeviet.getScrollbarWidth() + 'px');
                body.classList.add('cr-md-open');
            }, 1);
            setTimeout(() => {
                _offBsenforceFocus('md');
                if (typeof callback === 'function') {
                    callback(modal);
                }
                if (typeof closeCallback === 'function') {
                    nukeviet.cr.mdDb.cb = closeCallback;
                } else if (callback === 'recaptchareset') {
                    loadCaptcha(modal);
                }
            }, 160);
        };

        // Hàm đóng modal
        window.modalHide = () => {
            if (!document.body.classList.contains('cr-md-open')) {
                return;
            }
            const modal = document.getElementById('sitemodal');
            modal.querySelector('[data-cr-dismiss="modal"]').click();
        };
    }

    if (typeof modalShowByObj === 'undefined') {
        window.modalShowByObj = (obj, callback) => {
            if (!(obj instanceof Element)) {
                obj = document.querySelector(obj);
            }
            if (!obj) {
                return;
            }
            modalShow(obj.getAttribute('title'), obj.innerHTML, callback);
        };
    }

    // Alertbox + Confirm box
    if (typeof nukeviet.confirm !== 'function') {
        nukeviet.confirm = (message, cbConfirm, cbCancel, cancelBtn) => {
            const body = document.body;
            if (body.classList.contains('cr-alert-open')) {
                return;
            }
            body.classList.add('cr-alert-open');
            if (typeof cancelBtn == 'undefined') {
                cancelBtn = true;
            }
            if (typeof cbConfirm == 'undefined') {
                cbConfirm = () => {};
            }
            if (typeof cbCancel == 'undefined') {
                cbCancel = () => {};
            }

            const id = 'alert-' + nv_randomPassword(8);

            // Ghi nhớ phần tử đang focus để trả lại khi đóng
            const prevFocus = document.activeElement;

            // Đối tượng box
            const box = document.createElement('div');
            box.id = id;
            box.classList.add('cr-alert', 'cr-fade');
            box.setAttribute('tabindex', '-1');
            box.setAttribute('aria-labelledby', `${id}-body`);
            box.setAttribute('aria-hidden', 'true');
            box.innerHTML = `<div class="cr-alert-dialog cr-alert-dialog-scrollable">
                <div class="cr-alert-content">
                    <div class="cr-alert-body" id="${id}-body"></div>
                    <div class="cr-alert-footer" id="${id}-footer">
                        <button type="button" class="cr-btn cr-btn-icon cr-btn-primary" id="${id}-confirm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="cr-svg-icon" viewBox="0 0 16 16">
                                <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425z"/>
                            </svg> ` + nv_confirm + `
                        </button>
                        ` + (cancelBtn ? `<button type="button" class="cr-btn cr-btn-icon cr-btn-secondary" id="${id}-close">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="cr-svg-icon" viewBox="0 0 16 16">
                                <path d="M4.646 4.646a.5.5 0 0 1 .708 0L8 7.293l2.646-2.647a.5.5 0 0 1 .708.708L8.707 8l2.647 2.646a.5.5 0 0 1-.708.708L8 8.707l-2.646 2.647a.5.5 0 0 1-.708-.708L7.293 8 4.646 5.354a.5.5 0 0 1 0-.708"/>
                            </svg> ` + nv_close + `
                        </button>` : '') + `
                    </div>
                </div>
            </div>`;
            const boxBody = box.querySelector('.cr-alert-body');
            if (typeof message == 'object' && message.html) {
                boxBody.innerHTML = message.message;
            } else {
                boxBody.textContent = htmlEntityDecode(message);
            }
            // Click ngoài alert box
            box.addEventListener('click', (event) => {
                const content = box.querySelector('.cr-alert-content');
                if (!box.classList.contains('cr-alert-static') && !content.contains(event.target) && !event.target.closest('.cr-alert-content')) {
                    box.classList.add('cr-alert-static');
                    setTimeout(() => {
                        box.classList.remove('cr-alert-static');
                    }, 310);
                }
            });

            // Đối tượng backdrop
            const backdrop = document.createElement('div');
            backdrop.classList.add('cr-alert-backdrop', 'cr-fade');

            body.append(box, backdrop);

            box.removeAttribute('aria-hidden');
            box.setAttribute('aria-modal', 'true');
            box.style.display = 'block';

            const cOverflow = body.style.overflow;
            const cPaddingRight = body.style.paddingRight;
            const cVScroll = document.documentElement.scrollHeight > window.innerHeight;

            setTimeout(() => {
                box.classList.add('cr-show');
                backdrop.classList.add('cr-show');

                body.style.overflow = 'hidden';
                cVScroll && (body.style.paddingRight = nukeviet.getScrollbarWidth() + 'px');

                // Chuyển focus vào nút xác nhận
                document.getElementById(id + '-confirm').focus();
            }, 1);

            // Xử lý nút ấn
            const close = (event) => {
                ([...box.querySelectorAll('button')].map(ele => ele.setAttribute('disabled', 'disabled')));

                body.style.overflow = cOverflow;
                body.style.paddingRight = cPaddingRight;
                if (body.getAttribute('style') === '') {
                    body.removeAttribute('style');
                }
                if (body.getAttribute('class') === '') {
                    body.removeAttribute('class');
                }

                box.classList.remove('cr-show');
                backdrop.classList.remove('cr-show');
                setTimeout(() => {
                    box.style.display = 'none';
                    body.removeChild(box);
                    body.removeChild(backdrop);
                    body.classList.remove('cr-alert-open');

                    // Trả focus về phần tử trước khi mở, làm trước callback để callback có thể chuyển focus đi nơi khác
                    if (prevFocus && prevFocus !== body && typeof prevFocus.focus === 'function' && document.contains(prevFocus)) {
                        prevFocus.focus({
                            preventScroll: true
                        });
                    }

                    if (event == 'confirm') {
                        cbConfirm();
                    } else if (event == 'cancel') {
                        cbCancel();
                    }
                }, 150);
            }
            if (cancelBtn) {
                document.getElementById(id + '-close').addEventListener('click', () => {
                    close('cancel');
                });
            }
            document.getElementById(id + '-confirm').addEventListener('click', () => {
                close('confirm');
            });
        };

        // ESC để đóng alert box
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && document.body.classList.contains('cr-alert-open')) {
                const al = document.querySelector('.cr-alert');
                if (al) {
                    const btnClose = al.querySelector('.cr-btn-secondary');
                    if (btnClose) {
                        btnClose.click();
                        return;
                    }
                    const btnConfirm = al.querySelector('.cr-btn-primary');
                    if (btnConfirm) {
                        btnConfirm.click();
                    }
                }
            }
        });

        /*
         * Enter để confirm
         * Bắt ở keydown để lần nhấn Enter mở hộp (gửi form, kích hoạt nút) không tự xác nhận luôn khi nhả phím
         */
        document.addEventListener('keydown', function(event) {
            if (event.key !== 'Enter' || event.isComposing || !document.body.classList.contains('cr-alert-open')) {
                return;
            }
            const al = document.querySelector('.cr-alert');
            if (!al) {
                return;
            }
            // Giữ phím Enter: chặn luôn để không kích hoạt nút đang focus trong hộp
            if (event.repeat) {
                event.preventDefault();
                return;
            }
            // Đang focus nút trong hộp (VD nút Đóng) thì để trình duyệt tự kích hoạt nút đó
            if (al.contains(event.target) && event.target.closest('button')) {
                return;
            }
            const btnConfirm = al.querySelector('.cr-btn-primary');
            if (btnConfirm) {
                // Chặn hành động mặc định của phần tử bên dưới (gửi form, click nút)
                event.preventDefault();
                btnConfirm.click();
            }
        });
    }

    if (typeof nukeviet.alert !== 'function') {
        nukeviet.alert = (message, callback) => {
            if (typeof callback == 'undefined') {
                callback = () => {};
            }
            nukeviet.confirm(message, callback, () => {}, false);
        };
    }

    if (typeof nvConfirm !== 'function') {
        window.nvConfirm = nukeviet.confirm;
    }

    if (typeof nvAlert !== 'function') {
        window.nvAlert = nukeviet.alert;
    }

    // Toast
    if (!document.getElementById('site-toasts')) {
        nukeviet.cr.toast = {
            hasKbInter: false,
            hasMInter: false
        };

        /**
         * Xử lý hành động hover và di chuột ra khỏi toast
         *
         * @param {HTMLElement} item
         * @param {Event} event
         */
        const _ToastInteraction = (item, event) => {
            const isInter = (event.type === 'mouseover' || event.type === 'focusin') ? true : false;
            const toasts = document.getElementById('site-toasts');

            switch (event.type) {
                case 'mouseover':
                case 'mouseout': {
                    nukeviet.cr.toast.hasMInter = isInter
                    break
                }

                case 'focusin':
                case 'focusout': {
                    nukeviet.cr.toast.hasKbInter = isInter
                    break
                }

                default: {
                    break
                }
            }

            if (isInter) {
                toasts.querySelectorAll('.cr-toast').forEach(item => {
                    if (item.dataset._timeout) {
                        clearTimeout(item.dataset._timeout);
                    }
                });
                return
            }

            const nextElement = event.relatedTarget
            if (item === nextElement || item.contains(nextElement)) {
                return;
            }

            toasts.querySelectorAll('.cr-toast').forEach(item => {
                item.dataset._timeout = setTimeout(() => {
                    _ToastTimeout(item);
                }, 5000);
            });
        };

        /**
         * Ẩn toast tự động
         *
         * @param {HTMLElement} item
         */
        const _ToastTimeout = (item) => {
            _ToastHide(item);
        };

        const _ToastHide = (item) => {
            item.classList.add('cr-showing');
            setTimeout(() => {
                item.remove();

                let toasts = document.getElementById('site-toasts');
                if (!toasts.querySelector('.cr-toast')) {
                    toasts.classList.add('cr-d-none');
                }
            }, 151);
        };

        /**
         *
         * @param {String | Object} text
         * @param {'secondary' | 'error' | 'danger' | 'primary' | 'success' | 'info' | 'warning' | 'light' | 'dark'} level
         * @param {'s' | 'c'} halign
         * @param {'t' | 'm' | 'c'} valign
         */
        nukeviet.toast = (text, level, halign, valign) => {
            let toasts = document.getElementById('site-toasts');
            if (!toasts) {
                toasts = document.createElement('div');
                toasts.id = 'site-toasts';
                toasts.classList.add('cr-toasts', 'cr-d-none');
                toasts.innerHTML = `<div class="cr-toast-lists">
                    <div class="cr-toast-items" aria-live="polite" aria-atomic="true"></div>
                </div>`;
                document.body.appendChild(toasts);
            }
            const items = toasts.querySelector('.cr-toast-items');
            const toastsScroll = toasts.querySelector('.cr-toast-lists');

            const id = nv_randomPassword(8);
            const tLevel = {
                'secondary': 'cr-toast-lev-secondary',
                'error': 'cr-toast-lev-danger',
                'danger': 'cr-toast-lev-danger',
                'primary': 'cr-toast-lev-primary',
                'success': 'cr-toast-lev-success',
                'info': 'cr-toast-lev-info',
                'warning': 'cr-toast-lev-warning',
                'light': 'cr-toast-lev-light',
                'dark': 'cr-toast-lev-dark',
            };
            const hAlign = {
                's': ' cr-toast-start',
                'c': ' cr-toast-center',
            };
            const vAlign = {
                't': ' cr-toast-top',
                'm': ' cr-toast-middle',
                'c': ' cr-toast-middle',
            };
            level = tLevel[level] || ' ';
            halign = hAlign[halign] || '';
            valign = vAlign[valign] || '';

            const align = halign + valign;
            const allAlign = 'cr-toast-top cr-toast-start cr-toast-center cr-toast-middle';

            const item = document.createElement('div');
            item.setAttribute('data-id', id);
            item.setAttribute('id', 'toast-' + id);
            item.setAttribute('role', 'alert');
            item.setAttribute('aria-live', 'assertive');
            item.setAttribute('aria-atomic', 'true');
            item.className = 'cr-toast cr-fade cr-showing ' + level;
            item.dataset._timeout = null;

            const itemBody = document.createElement('div');
            itemBody.className = 'cr-toast-body';
            if (typeof text === 'object') {
                itemBody.innerHTML = text.message;
            } else {
                itemBody.textContent = htmlEntityDecode(text);
            }

            const itemClose = document.createElement('div');
            itemClose.className = 'cr-toast-close';

            const btnClose = document.createElement('button');
            btnClose.type = 'button';
            btnClose.className = 'cr-btn-close';
            btnClose.setAttribute('data-cr-dismiss', 'toast');
            btnClose.setAttribute('aria-label', nv_close);
            btnClose.addEventListener('click', (event) => {
                event.preventDefault();
                btnClose.disabled = true;
                _ToastHide(item);
            });

            itemClose.appendChild(btnClose);

            item.appendChild(itemBody);
            item.appendChild(itemClose);

            items.appendChild(item);

            if (align != '') {
                allAlign.split(' ').forEach(cls => {
                    if (cls.trim()) toasts.classList.remove(cls);
                });
                align.split(' ').forEach(cls => {
                    if (cls.trim()) toasts.classList.add(cls);
                });
            }
            toasts.classList.remove('cr-d-none');

            item.classList.add('cr-show');
            toastsScroll.scrollTop = toastsScroll.scrollHeight;
            setTimeout(() => {
                item.classList.remove('cr-showing');
                item.dataset._timeout = setTimeout(() => {
                    _ToastTimeout(item);
                }, 5000);
                item.addEventListener('mouseover', (event) => {  _ToastInteraction(item, event); });
                item.addEventListener('mouseout', (event) => {  _ToastInteraction(item, event); });
                item.addEventListener('focusin', (event) => {  _ToastInteraction(item, event); });
                item.addEventListener('focusout', (event) => {  _ToastInteraction(item, event); });
            }, 151);
        };

        if (typeof nvToast !== 'function') {
            window.nvToast = nukeviet.toast;
        }
    }
});

/**
 * Kiểm tra tên người hợp lệ
 *
 * @param {String} val
 * @returns {Boolean}
 */
function person_name_check(val) {
    return val === '' || nv_uname_filter.test(val);
}

/**
 * Kiểm tra bắt buộc tên người hợp lệ
 *
 * @param {String} val
 * @returns {Boolean}
 */
function required_person_name_check(val) {
    return val !== '' && nv_uname_filter.test(val);
}

document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-toggle]');
    if (!btn) {
        return;
    }

    // Thay đổi ảnh đại diện
    if (btn.dataset.toggle === 'changeAvatar') {
        e.preventDefault();

        const isAdmin = btn.dataset.admin === '1';
        if (nv_safemode && !isAdmin) {
            return;
        }

        const url = btn.dataset.url;
        const action = btn.dataset.action || 'upd';
        const ct = `<div class="cr-avatar-container">
            <iframe src="${url}" allowfullscreen></iframe>
        </div>`;
        // Xử lý các sự kiện gửi từ khung change avatar
        const onMessage = (event) => {
            const iframe = document.querySelector('.cr-avatar-container iframe');
            if (!iframe || event.source !== iframe.contentWindow) {
                return;
            }
            const data = event.data;
            if (!data || typeof data.type !== 'string') {
                return;
            }

            if (data.type === 'nv.avatar.setHeight') {
                // Cập nhật chiều cao của iframe để phù hợp với nội dung bên trong
                iframe.style.height = data.height + 'px';
            } else if (data.type === 'nv.avatar.done') {
                // Trả về dữ liệu từ khung change avatar
                if (data.redirect) {
                    window.top.location.href = data.redirect;
                    return;
                }
                const callback = btn.dataset.callback || null;
                if (callback && typeof window[callback] === 'function') {
                    // Hành động tùy chỉnh
                    window[callback](data);
                } else if (action === 'upd') {
                    // Hành động reload trang để tự cập nhật ảnh mới
                    location.reload();
                    return;
                } else if (action === 'value') {
                    // Hành động cập nhật lại value của input
                    const selector = btn.dataset.target || null;
                    if (selector) {
                        const input = document.querySelector(selector);
                        if (input && data.src) {
                            input.value = data.src;
                        }
                    }
                } else if (action === 'src') {
                    // Hành động cập nhật lại src của ảnh selector khác
                    const selector = btn.dataset.target || null;
                    if (selector) {
                        const img = document.querySelector(selector);
                        if (img && data.src) {
                            // Thêm tham số thời gian để không dính ảnh cũ trong cache
                            img.src = data.src + (data.src.indexOf('?') === -1 ? '?' : '&') + 't=' + Date.now();
                        }
                    }
                }
                modalHide();
            }
        };

        window.addEventListener('message', onMessage);
        // Gỡ listener khi đóng khung, nếu không mỗi lần mở lại chồng thêm một cái
        modalShow(btn.dataset.title, ct, null, () => {
            window.removeEventListener('message', onMessage);
        });
    }
});

;
/**
 * NukeViet Content Management System
 * @version 5.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2026 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

/**
 * Code ở tệp này cần không phụ thuộc vào thư viện làm giao diện
 * giả sử bootstrap 3, 4, 5 hoặc fontawesome. Nếu phụ thuộc hãy đặt code
 * ở riêng giao diện đó.
 */

'use strict';

var myTimerPage = '', myTimersecField = '';

/**
 * Dừng bộ đếm thời gian không dùng site và chạy lại
 */
function timeoutsesscancel() {
    $("#timeoutsess").slideUp(200, function() {
        clearInterval(myTimersecField);
        myTimerPage = setTimeout(function() {
            timeoutsessrun()
        }, nv_check_pass_mstime)
    })
}

/**
 * Chạy bộ đếm thời gian không dùng site
 */
function timeoutsessrun() {
    clearInterval(myTimerPage);
    $("#secField").text("60");
    $("#timeoutsess").show();
    var b = (new Date).getTime();
    myTimersecField = setInterval(function() {
        var a = (new Date).getTime();
        a = 60 - Math.round((a - b) / 1E3);
        0 <= a ? $("#secField").text(a) : -3 > a && (clearInterval(myTimersecField), $(window).unbind(), $.ajax({
            type: "POST",
            cache: !1,
            url: nv_base_siteurl + "index.php?" + nv_lang_variable + "=" + nv_lang_data + "&" + nv_name_variable + "=users&" + nv_fc_variable + "=logout",
            data: "nv_ajax_login=1&system=1"
        }).done(function() {
            location.reload();
        }));
    }, 1E3);
}

/**
 * Tắt thông báo thu thập cookie
 */
function cookie_notice_hide() {
    nv_setCookie(nv_cookie_prefix + '_cn', '1', 365);
    $(".cookie-notice").hide()
}

/**
 * Kích hoạt event khi ấn Enter
 *
 * @param {Event} e
 * @param {HTMLElement} obj
 * @param {String} objEvent
 */
function enterToEvent(e, obj, objEvent) {
    13 != e.which || e.shiftKey || (e.preventDefault(), $(obj).trigger(objEvent))
}

/**
 * Chọn tất cả
 *
 * @param {HTMLElement} a
 */
function checkAll(a) {
    $(".checkAll", a).is(":checked") ? ($(".checkSingle", a).not(":disabled").each(function() {
        $(this).prop("checked", !0)
    }), $(".checkBtn", a).length && $(".checkBtn", a).prop("disabled", !1)) : ($(".checkSingle", a).not(":disabled").each(function() {
        $(this).prop("checked", !1)
    }), $(".checkBtn", a).length && $(".checkBtn", a).prop("disabled", !0))
}

/**
 * Chọn từng dòng trong danh sách
 *
 * @param {HTMLElement} a
 */
function checkSingle(a) {
    var checked = 0,
        unchecked = 0;
    $(".checkSingle", a).not(":disabled").each(function() {
        $(this).is(":checked") ? checked++ : unchecked++
    });
    0 != checked && 0 == unchecked ? $(".checkAll", a).prop("checked", !0) : $(".checkAll", a).prop("checked", !1);
    $(".checkBtn", a).length && (checked ? $(".checkBtn", a).prop("disabled", !1) : $(".checkBtn", a).prop("disabled", !0))
}

/**
 * Đổi URL trang web mà không làm load lại trang
 *
 * @param {String} url
 */
function locationReplace(url) {
    var uri = window.location.href.substring(window.location.protocol.length + window.location.hostname.length + 2);
    if (url != uri && history.pushState) {
        history.pushState(null, null, url)
    }
}

/**
 * Mở form đăng nhập trong modal
 *
 * @param {String} redirect
 * @returns {Boolean}
 */
function loginForm(redirect) {
    if (nv_is_user == 1) {
        return !1;
    }

    var url = nv_base_siteurl + 'index.php?' + nv_lang_variable + '=' + nv_lang_data + '&' + nv_name_variable + '=users&' + nv_fc_variable + '=login';
    if (!!redirect) {
        url += '&nv_redirect=' + redirect;
    }
    $.ajax({
        type: 'POST',
        url: url,
        cache: !1,
        data: '&nv_ajax=1',
        dataType: "json"
    }).done(function(res) {
        if (res.sso) {
            window.location.href = res.sso;
            return !1;
        }
        modalShow('', res.html, 'recaptchareset');
    });
    return !1
}

/**
 * Xử lý sau khi đăng nhập GSI
 *
 * @param {Object} response
 */
function GIDHandleCredentialResponse(response) {
    $.ajax({
        type: 'POST',
        url: $('#g_id_onload').data('url'),
        cache: !1,
        data: {
            'credential': response.credential,
            'nv_redirect': $('#g_id_onload').data('redirect'),
            '_csrf': $('#g_id_onload').data('csrf')
        },
        dataType: "json"
    }).done(function(a) {
        if (a.status == 'error') {
            alert(a.mess);
            if (a.is_reload) {
                location.reload()
            }
        } else if (a.status == 'success') {
            if (typeof a.redirect != 'undefined' && a.redirect != '') {
                window.location.href = a.redirect;
                return 1;
            }
            location.reload();
        } else if (a.status == 'OK') {
            modalShow('', $('#g_id_confirm').html(), () => {
                const modal = document.getElementById('sitemodal');
                const mdBody = modal.querySelector('.cr-md-body');
                $('a', mdBody).on('click', function(e) {
                    e.preventDefault();
                    modalHide();
                    nv_open_browse(a.redirect, "NVOPID", 550, 500, "resizable=no,scrollbars=1,toolbar=no,location=no,titlebar=no,menubar=0,location=no,status=no");
                });
            });
        }
    })
}

/**
 * Build lại captcha khi ấn nút đổi captcha
 *
 * @param {HTMLElement | undefined} obj
 */
function loadCaptcha(obj) {
    if ("undefined" === typeof obj) {
        obj = $('body')
    }
    if ($('[data-toggle=recaptcha]', obj).length) {
        reCaptcha2Recreate(obj);
        "undefined" != typeof grecaptcha ? reCaptcha2OnLoad() : reCaptcha2ApiLoad()
    } else if ($("[data-recaptcha2]", obj).length && "undefined" == typeof grecaptcha) {
        reCaptcha2ApiLoad()
    } else if ($("[data-recaptcha3]", obj).length && "undefined" == typeof grecaptcha) {
        reCaptcha3ApiLoad()
    } else if ($("[data-turnstile]", obj).length) {
        turnstileRecreate(obj);
        "undefined" != typeof turnstile ? turnstileOnLoad() : turnstileApiLoad();
    }
}

/**
 * Đổi captcha - Hàm này dùng để gọi nếu muốn đổi captcha
 *
 * @param {HTMLElement | undefined} a
 * @returns {boolean}
 */
function change_captcha(a) {
    loadCaptcha();
    if ($("img.captchaImg").length) {
        $("img.captchaImg").attr("src", nv_base_siteurl + "sload.php?scaptcha=captcha&nocache=" + nv_randomPassword(10));
        "undefined" != typeof a && "" != a && $(a).val("");
    }
    return !1
}

/**
 * Thay mới captcha của form
 *
 * @param {HTMLElement} form
 */
function formChangeCaptcha(form) {
    var btn = $("[onclick*=change_captcha], [data-toggle=change_captcha]", form);
    btn.length && btn.trigger('click');
    if ($('[data-toggle=recaptcha]', form).length || $("[data-recaptcha2], [data-recaptcha3]", $(form).parent()).length) {
        change_captcha();
    }
}

/**
 * Check xem các biến phục vụ Recaptcha đã đủ chưa
 *
 * @returns {Number}
 */
function isRecaptchaCheck() {
    if (nv_recaptcha_sitekey == '') return 0;
    return (nv_recaptcha_ver == 2 || nv_recaptcha_ver == 3) ? nv_recaptcha_ver : 0
}

/**
 * Reset recaptcha V2 trên các thẻ có data-toggle=recaptcha (reset inline recaptcha V2)
 *
 * @param {HTMLElement} obj
 */
function reCaptcha2Recreate(obj) {
    $('[data-toggle=recaptcha]', $(obj)).each(function() {
        if (!$('#modal-' + $(this).attr('id')).length) {
            var callFunc = $(this).data('callback'),
                pnum = $(this).data('pnum'),
                btnselector = $(this).data('btnselector'),
                size = ($(this).data('size') && $(this).data('size') == 'compact') ? 'compact' : '',
                id = "recaptcha" + (new Date().getTime()) + nv_randomPassword(8),
                div = '<div id="' + id + '" data-toggle="recaptcha"';
            callFunc && (div += ' data-callback="' + callFunc + '"');
            pnum && (div += ' data-pnum="' + pnum + '"');
            btnselector && (div += ' data-btnselector="' + btnselector + '"');
            size && (div += ' data-size="' + size + '"');
            div += '></div>';
            $(this).replaceWith(div)
        }
    })
}

/**
 * Reset turnstile trên các thẻ có data-toggle=turnstile (reset inline turnstile)
 *
 * @param {HTMLElement} obj
 */
function turnstileRecreate(obj) {
    $('[data-toggle=turnstile]', $(obj)).each(function() {
        if (!$('#modal-' + $(this).attr('id')).length) {
            var callFunc = $(this).data('callback'),
                pnum = $(this).data('pnum'),
                btnselector = $(this).data('btnselector'),
                size = ($(this).data('size') && $(this).data('size') == 'compact') ? 'compact' : '',
                id = "turnstile" + (new Date().getTime()) + nv_randomPassword(8),
                div = '<div id="' + id + '" data-toggle="turnstile"';
            callFunc && (div += ' data-callback="' + callFunc + '"');
            pnum && (div += ' data-pnum="' + pnum + '"');
            btnselector && (div += ' data-btnselector="' + btnselector + '"');
            size && (div += ' data-size="' + size + '"');
            div += '></div>';
            $(this).replaceWith(div)
        }
    })
}

/**
 * Làm sạch form chống XSS
 *
 * @param {HTMLElement} form
 */
function formXSSsanitize(form) {
    $(form).find("input, textarea").not(":submit, :reset, :image, :file, :disabled").not('[data-sanitize-ignore]').each(function() {
        let value;
        if (this.dataset.editorname && window.nveditor && window.nveditor[this.dataset.editorname]) {
            value = window.nveditor[this.dataset.editorname].getData();
        } else {
            value = $(this).val();
        }
        $(this).val(DOMPurify.sanitize(value, {}));
    });
}

/**
 * Xử lý khi ấn nút submit form:
 * - Làm sạch chống XSS
 * - Check lỗi trước khi submit
 * - Gọi reCaptcha, turnstile, captcha nếu có
 * - Submit form
 *
 * @param {Event} event
 * @param {HTMLElement} form
 * @returns
 */
function btnClickSubmit(event, form) {
    event.preventDefault();

    $(form).find("textarea").each(function() {
        if (this.dataset.editorname && window.nveditor && window.nveditor[this.dataset.editorname]) {
            $(this).val(window.nveditor[this.dataset.editorname].getData());
        }
    });

    if (XSSsanitize) {
        formXSSsanitize(form);
    }

    if ($(form).attr('data-precheck')) {
        var preCheck = $(form).data('precheck');
        if ('string' == typeof preCheck && "function" === typeof window[preCheck]) {
            if (!window[preCheck](form)) {
                return !1
            }
        }
    }
    if ($(form).attr('data-recaptcha3')) {
        reCaptchaExecute(form, function() {
            $(form).submit();
        })
    } else if ($(form).attr('data-recaptcha2')) {
        reCaptcha2Execute(form, function() {
            $(form).submit();
        })
    } else if ($(form).attr('data-turnstile')) {
        turnstileExecute(form, function() {
            $(form).submit();
        })
    } else if ($(form).attr('data-captcha')) {
        captchaExecute(form, function() {
            $(form).submit();
        })
    } else {
        $(form).submit();
    }
}

/**
 * Kiểm tra chạy callback sau khi xác thực captcha
 *
 * @param {Function} callFunc
 */
function captchaCallFuncLoad(callFunc) {
    if ("function" === typeof callFunc) {
        callFunc()
    } else if ('string' == typeof callFunc && "function" === typeof window[callFunc]) {
        window[callFunc]()
    }
}

/**
 * Xử lý sau khi gọi API reCaptcha v2 xong
 */
var reCaptcha2OnLoad = function() {
    // Init captcha 2 trên các element có data-toggle=recaptcha (build inline recaptcha V2)
    $('[data-toggle=recaptcha]').each(function() {
        var id = $(this).attr('id'),
            callFunc = $(this).data('callback'),
            size = ($(this).data('size') && $(this).data('size') == 'compact') ? 'compact' : '';

        if (typeof window[callFunc] === 'function') {
            if (typeof nukeviet.reCapIDs[id] === "undefined") {
                nukeviet.reCapIDs[id] = grecaptcha.render(id, {
                    'sitekey': nv_recaptcha_sitekey,
                    'type': nv_recaptcha_type,
                    'size': size,
                    'callback': callFunc
                })
            } else {
                grecaptcha.reset(nukeviet.reCapIDs[id])
            }
        } else {
            if (typeof nukeviet.reCapIDs[id] === "undefined") {
                var pnum = parseInt($(this).data('pnum')),
                    btnselector = $(this).data('btnselector'),
                    btn = $('#' + id),
                    k = 1;

                for (k; k <= pnum; k++) {
                    btn = btn.parent();
                }
                btn = $(btnselector, btn);
                if (btn.length) {
                    btn.prop('disabled', true);
                }

                nukeviet.reCapIDs[id] = grecaptcha.render(id, {
                    'sitekey': nv_recaptcha_sitekey,
                    'type': nv_recaptcha_type,
                    'size': size,
                    'callback': function() {
                        reCaptcha2Callback(id, false)
                    },
                    'expired-callback': function() {
                        reCaptcha2Callback(id, true)
                    },
                    'error-callback': function() {
                        reCaptcha2Callback(id, true)
                    }
                })
            } else {
                grecaptcha.reset(nukeviet.reCapIDs[id])
            }
        }
    })
}

/**
 * Hàm xử lý sau khi inline reCaptcha v2  hoặc turnstile được tạo xong, hết hạn, xác thực xong
 * mặc định là disabled nút submit nếu tạo, hết hạn và enable nếu xác thực xong
 *
 * @param {String} id
 * @param {Boolean} val
 */
var reCaptcha2Callback = function(id, val) {
    var btn = $('#' + id),
        pnum = parseInt(btn.data('pnum')),
        btnselector = btn.data('btnselector'),
        k = 1;
    for (k; k <= pnum; k++) {
        btn = btn.parent();
    }
    btn = $(btnselector, btn);
    if (btn.length) {
        btn.prop('disabled', val);
    }
}

/**
 * Mở modal captcha lên
 *
 * @param {HTMLElement} modal
 * @param {Function | undefined | null} showCb
 * @param {Function | undefined | null} shownCb
 */
function _showCaptchaModal(modal, showCb, shownCb) {
    nukeviet.cr.mdCapDb = {
        overflow: null,
        paddingRight: null,
        scroll: null
    };

    const body = document.body;
    const backdrop = document.createElement('div');

    backdrop.classList.add('cr-cap-backdrop', 'cr-fade');
    body.append(backdrop);

    modal.removeAttribute('aria-hidden');
    modal.setAttribute('aria-modal', 'true');
    modal.style.display = 'block';

    nukeviet.cr.mdCapDb.overflow = body.style.overflow;
    nukeviet.cr.mdCapDb.paddingRight = body.style.paddingRight;
    nukeviet.cr.mdCapDb.scroll = document.documentElement.scrollHeight > window.innerHeight;

    setTimeout(() => {
        modal.classList.add('cr-show');
        backdrop.classList.add('cr-show');

        body.style.overflow = 'hidden';
        nukeviet.cr.mdCapDb.scroll && (body.style.paddingRight = nukeviet.getScrollbarWidth() + 'px');
        body.classList.add('cr-cap-open');
    }, 1);
    if (showCb) {
        showCb();
    }
    setTimeout(() => {
        _offBsenforceFocus('cap');
        if (shownCb) {
            shownCb();
        }
    }, 160);
}

/**
 * Mở modal captcha hình lên để xác thực
 *
 * @param {HTMLElement} obj
 * @param {Function} callFunc
 */
var captchaExecute = function(obj, callFunc) {
    let mdCap = document.getElementById('modal-img-captcha');
    const body = document.body;
    if (!mdCap) {
        mdCap = document.createElement('div');
        mdCap.id = 'modal-img-captcha';
        mdCap.classList.add('cr-cap', 'cr-fade');
        mdCap.setAttribute('tabindex', '-1');
        mdCap.setAttribute('aria-labelledby', 'modal-img-captcha-label');
        mdCap.setAttribute('aria-hidden', 'true');
        mdCap.innerHTML = `<div class="cr-cap-dialog">
            <div class="cr-cap-content">
                <div class="cr-cap-header">
                    <div class="cr-cap-title" id="modal-img-captcha-label">${nukeviet.i18n.seccode1}</div>
                    <button type="button" class="cr-btn-close" data-cr-dismiss="modal" aria-label="${nukeviet.i18n.close}"></button>
                </div>
                <div class="cr-cap-body cr-center">
                    <div class="cr-cap-img">
                        <img class="captchaImg" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=" width="${nv_gfx_width}" height="${nv_gfx_height}" alt="Captcha Image" title="${nukeviet.i18n.seccode}" aria-label="${nukeviet.i18n.seccode}">
                        <span class="cr-pointer" data-toggle="change_captcha" data-obj="#modal-captcha-value" title="${nukeviet.i18n.captcharefresh}" aria-label="${nukeviet.i18n.captcharefresh}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z"/>
                                <path d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466"/>
                            </svg>
                        </span>
                    </div>
                    <div class="cr-cap-input">
                        <label for="modal-captcha-value">${nukeviet.i18n.seccode} <span class="cr-danger">(*)</span></label>
                        <input type="text" id="modal-captcha-value" value="" class="cr-fcontrol" maxlength="${nv_gfx_num}" data-toggle="enterToEvent" data-obj="#modal-captcha-button" data-obj-event="click">
                        <div class="cr-invalid-feedback"></div>
                    </div>
                    <button type="button" id="modal-captcha-button" class="cr-btn cr-btn-primary">${nv_confirm}</button>
                </div>
            </div>
        </div>`;
        body.appendChild(mdCap);
    }

    mdCap.querySelectorAll('.is-invalid').forEach(el => {
        el.classList.remove('is-invalid');
    });
    mdCap.querySelectorAll('.invalid-feedback').forEach(el => {
        el.textContent = '';
    });
    change_captcha('#modal-captcha-value');
    _showCaptchaModal(mdCap, () => {
        const btn = document.getElementById('modal-captcha-button');
        btn.replaceWith(btn.cloneNode(true));
        document.getElementById('modal-captcha-button').addEventListener('click', (event) => {
            event.preventDefault();

            const cIpt = document.getElementById('modal-captcha-value');
            let captcha = trim(strip_tags(cIpt.value));

            if (captcha.length < parseInt(cIpt.getAttribute('maxlength'))) {
                cIpt.classList.add('is-invalid');
                cIpt.nextElementSibling.textContent = nv_code;
                cIpt.focus();
            } else {
                mdCap.querySelector('[data-cr-dismiss="modal"]').click();
                if (obj instanceof jQuery) {
                    obj = obj[0];
                }

                let name = obj.dataset.captcha;
                let input = obj.querySelector('[name="' + name + '"]');

                if (input) {
                    input.value = captcha;
                } else {
                    input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = name;
                    input.value = captcha;
                    obj.appendChild(input);
                }

                setTimeout(() => {
                    captchaCallFuncLoad(callFunc);
                }, 100);
            }
        });
    }, () => {
        document.getElementById('modal-captcha-value').focus();
    });
}

/**
 * Kích hoạt recaptcha 2 khi submit form có recaptcha2
 *
 * @param {HTMLElement} obj
 * @param {Function} callFunc
 * @returns {boolean}
 */
var reCaptcha2Execute = function(obj, callFunc) {
    if ("undefined" === typeof grecaptcha) {
        reCaptcha2ApiLoad();
        setTimeout(function() {
            $('[type=submit]', obj).trigger('click')
        }, 2E3);
        return !1
    }

    var id = $(obj).attr('data-recaptcha2'),
        res = $("[name=g-recaptcha-response]", obj).val(),
        isExist = false;
    if (id.length == 16 && typeof nukeviet.reCapIDs[id] !== "undefined" && $('#' + nukeviet.reCapIDs[id]).length && !!res) {
        if (grecaptcha.getResponse(nukeviet.reCapIDs[id]) == res) {
            isExist = true
        }
    }
    if (isExist) {
        captchaCallFuncLoad(callFunc);
    } else {
        // Tạo id ngẫu nhiên cho captcha
        if (id.length != 16) {
            id = nv_randomPassword(16);
            $(obj).attr('data-recaptcha2', id);
        }
        // Thêm modal của captcha nếu chưa có
        const mdId = `modal-${id}`;
        let md = document.getElementById(mdId);
        if (!md) {
            md = document.createElement('div');
            md.id = mdId;
            md.classList.add('cr-cap', 'cr-fade');
            md.setAttribute('tabindex', '-1');
            md.setAttribute('aria-labelledby', `modal-${id}-label`);
            md.setAttribute('aria-hidden', 'true');
            md.innerHTML = `<div class="cr-cap-dialog">
                <div class="cr-cap-content">
                    <div class="cr-cap-header">
                        <div class="cr-cap-title" id="${id}-label">${verify_not_robot}</div>
                        <button type="button" class="cr-btn-close" data-cr-dismiss="modal" aria-label="${nukeviet.i18n.close}"></button>
                    </div>
                    <div class="cr-cap-body cr-center">
                        <div class="nv-recaptcha-default">
                            <div id="${id}" data-toggle="recaptcha"></div>
                        </div>
                    </div>
                </div>
            </div>`;
            document.body.appendChild(md);
        }
        _showCaptchaModal(md, () => {
            if (typeof nukeviet.reCapIDs[id] === "undefined") {
                nukeviet.reCapIDs[id] = grecaptcha.render(id, {
                    'sitekey': nv_recaptcha_sitekey,
                    'type': nv_recaptcha_type,
                    'callback': function(response) {
                        md.querySelector('[data-cr-dismiss="modal"]').click();
                        $("[name=g-recaptcha-response]", obj).length ? $("[name=g-recaptcha-response]", obj).val(response) : (response = $('<input type="hidden" name="g-recaptcha-response" value="' + response + '"/>'), $(obj).append(response));
                        setTimeout(function() {
                            captchaCallFuncLoad(callFunc);
                        }, 100);
                    }
                });
            } else {
                grecaptcha.reset(nukeviet.reCapIDs[id]);
            }
        });
    }
}

/**
 * Tải API reCaptcha v2
 */
var reCaptcha2ApiLoad = function() {
    if (isRecaptchaCheck() == 2) {
        var a = document.createElement("script");
        a.type = "text/javascript";
        a.defer = true;
        "undefined" !== typeof site_nonce && a.setAttribute('nonce', site_nonce);
        a.src = "//www.google.com/recaptcha/api.js?hl=" + nv_lang_interface + "&onload=reCaptcha2OnLoad&render=explicit";
        document.getElementsByTagName("head")[0].appendChild(a)
    }
}

/**
 * Thực thi reCaptcha v3
 *
 * @param {HTMLElement} obj
 * @param {Function} callFunc
 */
var reCaptchaExecute = function(obj, callFunc) {
    grecaptcha.execute(nv_recaptcha_sitekey, {
        action: "formSubmit"
    }).then(function(a) {
        $("[name=g-recaptcha-response]", obj).length ? $("[name=g-recaptcha-response]", obj).val(a) : (a = $('<input type="hidden" name="g-recaptcha-response" value="' + a + '"/>'), $(obj).append(a));
        captchaCallFuncLoad(callFunc)
    })
}

/**
 * Tải API reCaptcha v3
 */
var reCaptcha3ApiLoad = function() {
    if (isRecaptchaCheck() == 3) {
        var a = document.createElement("script");
        a.type = "text/javascript";
        a.defer = true;
        "undefined" !== typeof site_nonce && a.setAttribute('nonce', site_nonce);
        a.src = "//www.google.com/recaptcha/api.js?render=" + nv_recaptcha_sitekey;
        document.getElementsByTagName("head")[0].appendChild(a)
    }
}

function openID_result() {
    var resElement = $("#openidResult");
    resElement.fadeIn();
    setTimeout(function() {
        if (resElement.data('redirect') != '') {
            window.location.href = resElement.data('redirect');
        } else if (resElement.data('result') == 'success') {
            location.reload();
        } else {
            resElement.hide(0).html('').data('result', '').data('redirect', '');
        }
    }, 5000);
}

/**
 * Tải API Turnstile
 */
var turnstileApiLoad = () => {
    var a = document.createElement("script");
    a.type = "text/javascript";
    a.defer = true;
    "undefined" !== typeof site_nonce && a.setAttribute('nonce', site_nonce);
    a.src = "//challenges.cloudflare.com/turnstile/v0/api.js?onload=turnstileOnLoad&render=explicit";
    document.getElementsByTagName("head")[0].appendChild(a)
}

/**
 * Xử lý sau khi gọi API turnstile xong
 */
var turnstileOnLoad = function() {
    // Init turnstile trên các element có data-toggle=turnstile (build inline turnstile)
    $('[data-toggle=turnstile]').each(function() {
        var id = $(this).attr('id'),
            callFunc = $(this).data('callback'),
            size = ($(this).data('size') && $(this).data('size') == 'compact') ? 'compact' : '';

        if (typeof window[callFunc] === 'function') {
            if (typeof nukeviet.turnstileIDs[id] === "undefined") {
                nukeviet.turnstileIDs[id] = turnstile.render('#' + id, {
                    'sitekey': nv_turnstile_sitekey,
                    'size': size,
                    'theme': 'light',
                    'language': nv_lang_interface,
                    'callback': callFunc
                })
            } else {
                turnstile.reset(nukeviet.turnstileIDs[id])
            }
        } else {
            if (typeof nukeviet.turnstileIDs[id] === "undefined") {
                var pnum = parseInt($(this).data('pnum')),
                    btnselector = $(this).data('btnselector'),
                    btn = $('#' + id),
                    k = 1;

                for (k; k <= pnum; k++) {
                    btn = btn.parent();
                }
                btn = $(btnselector, btn);
                if (btn.length) {
                    btn.prop('disabled', true);
                }

                nukeviet.turnstileIDs[id] = turnstile.render('#' + id, {
                    'sitekey': nv_turnstile_sitekey,
                    'size': size,
                    'theme': 'light',
                    'language': nv_lang_interface,
                    'callback': function() {
                        reCaptcha2Callback(id, false)
                    },
                    'expired-callback': function() {
                        reCaptcha2Callback(id, true)
                    },
                    'error-callback': function() {
                        reCaptcha2Callback(id, true)
                    }
                })
            } else {
                turnstile.reset(nukeviet.turnstileIDs[id])
            }
        }
    })
}

/**
 * Kích hoạt turnstile 2 khi submit form có turnstile
 *
 * @param {HTMLElement} obj
 * @param {Function} callFunc
 * @returns
 */
var turnstileExecute = function(obj, callFunc) {
    if ("undefined" === typeof turnstile) {
        turnstileApiLoad();
        setTimeout(function() {
            $('[type=submit]', obj).trigger('click')
        }, 2E3);
        return !1
    }

    var id = $(obj).attr('data-turnstile'),
        res = $("[name=cf-turnstile-response]", obj).val(),
        isExist = false;
    if (id.length == 16 && typeof nukeviet.turnstileIDs[id] !== "undefined" && $('#' + nukeviet.turnstileIDs[id]).length && !!res) {
        if (turnstile.getResponse(nukeviet.turnstileIDs[id]) == res) {
            isExist = true
        }
    }
    if (isExist) {
        captchaCallFuncLoad(callFunc);
    } else {
        // Tạo id ngẫu nhiên cho captcha
        if (id.length != 16) {
            id = 'tt' + nv_randomPassword(14);
            $(obj).attr('data-turnstile', id);
        }
        // Thêm modal của captcha nếu chưa có
        const mdId = `modal-${id}`;
        let md = document.getElementById(mdId);
        if (!md) {
            md = document.createElement('div');
            md.id = mdId;
            md.classList.add('cr-cap', 'cr-fade');
            md.setAttribute('tabindex', '-1');
            md.setAttribute('aria-labelledby', `modal-${id}-label`);
            md.setAttribute('aria-hidden', 'true');
            md.innerHTML = `<div class="cr-cap-dialog">
                <div class="cr-cap-content">
                    <div class="cr-cap-header">
                        <div class="cr-cap-title" id="${id}-label">${verify_not_robot}</div>
                        <button type="button" class="cr-btn-close" data-cr-dismiss="modal" aria-label="${nukeviet.i18n.close}"></button>
                    </div>
                    <div class="cr-cap-body cr-center">
                        <div class="nv-recaptcha-default">
                            <div id="${id}" data-toggle="turnstile"></div>
                        </div>
                    </div>
                </div>
            </div>`;
            document.body.appendChild(md);
        }
        _showCaptchaModal(md, () => {
            if (typeof nukeviet.turnstileIDs[id] === "undefined") {
                nukeviet.turnstileIDs[id] = turnstile.render('#' + id, {
                    'sitekey': nv_turnstile_sitekey,
                    'theme': 'light',
                    'language': nv_lang_interface,
                    'callback': function(response) {
                        md.querySelector('[data-cr-dismiss="modal"]').click();
                        $("[name=cf-turnstile-response]", obj).length ? $("[name=cf-turnstile-response]", obj).val(response) : (response = $('<input type="hidden" name="cf-turnstile-response" value="' + response + '"/>'), $(obj).append(response));
                        setTimeout(function() {
                            captchaCallFuncLoad(callFunc);
                        }, 100);
                    }
                })
            } else {
                turnstile.reset(nukeviet.turnstileIDs[id]);
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    // Đóng modal captcha nói chung: recaptcha, turnstile, captcha
    document.addEventListener('click', (event) => {
        if (
            !event.target.matches('[data-cr-dismiss="modal"]') ||
            !document.body.classList.contains('cr-cap-open')
        ) {
            return;
        }
        event.preventDefault();

        const modal = event.target.closest('.cr-cap');
        const body = document.body;

        const backdrop = document.querySelector('.cr-cap-backdrop');

        body.classList.remove('cr-cap-open');
        body.style.overflow = nukeviet.cr.mdCapDb.overflow;
        body.style.paddingRight = nukeviet.cr.mdCapDb.paddingRight;
        if (body.getAttribute('style') === '') {
            body.removeAttribute('style');
        }
        if (body.getAttribute('class') === '') {
            body.removeAttribute('class');
        }

        modal.classList.remove('cr-show');
        backdrop.classList.remove('cr-show');
        setTimeout(() => {
            modal.style.display = 'none';
            modal.removeAttribute('aria-modal');
            modal.setAttribute('aria-hidden', 'true');
            body.removeChild(backdrop);
            _onBsenforceFocus('cap');
        }, 150);
    });
});

$(function() {
    // Modify all empty link
    $('body').on("click", 'a[href="#"], a[href=""]', function(e) {
        e.preventDefault();
    });

    if ($('a[data-target]').length) {
        $('a[data-target]').each(function() {
            $(this).attr('target', $(this).data('target'))
        })
    }

    // Add rel="noopener noreferrer nofollow" to all external links
    $('a[href^="http"]').not('a[href*="' + location.hostname + '"]').not('[rel*=dofollow]').attr({
        target: "_blank",
        rel: "noopener noreferrer nofollow"
    });

    // Show messger timeout login users
    nv_is_user && nv_check_pass_mstime != 0 && (myTimerPage = setTimeout(function() {
        timeoutsessrun()
    }, nv_check_pass_mstime));

    // Windows commands
    $('body').on('click', '[data-toggle=winCMD][data-cmd]', function(e) {
        e.preventDefault();
        if ($(this).data('cmd') == 'print') {
            window.print()
        } else if ($(this).data('cmd') == 'close') {
            window.close()
        } else if ($(this).data('cmd') == 'open') {
            window.open($(this).data('url'), $(this).data('win-name'), $(this).data('win-opts'))
        }
    });

    // timeoutsesscancel
    $('[data-toggle=timeoutsesscancel]').on('click', function(e) {
        e.preventDefault();
        timeoutsesscancel()
    });

    // Hide Cookie Notice Popup
    $('[data-toggle=cookie_notice_hide]').on('click', function(e) {
        e.preventDefault();
        cookie_notice_hide()
    });

    // JS của nv_generate_page
    $('body').on('click', '[data-toggle=gen-page-js][data-func][data-href][data-obj]', function(e) {
        e.preventDefault();
        if ('function' === typeof window[$(this).data('func')]) {
            window[$(this).data('func')]($(this).data('href'), $(this).data('obj'))
        }
    });

    // Gọi modal đăng nhập thành viên
    $('body').on('click', '[data-toggle=loginForm]', function(e) {
        e.preventDefault();
        $(this).data('redirect') ? loginForm($(this).data('redirect')) : loginForm()
    });

    // XSSsanitize + Captcha
    $('body').on('click', '[type=submit]:not([name])', function(e) {
        // Check if button is inside CKEditor UI
        // Selector matches elements with class starting with 'ck-' or containing ' ck-'
        // This covers all CKEditor 5 UI elements (dialogs, dropdowns, toolbars, etc.)
        if ($(this).closest('[class^="ck-"], [class*=" ck-"]').length) {
            return;
        }

        var form = $(this).parents('form');
        if (!$('[name=submit]', form).length) {
            btnClickSubmit(e, form)
        }
    });

    // Thay Captcha hình mới
    $('body').on('click', '[data-toggle=change_captcha]', function(e) {
        e.preventDefault();
        $(this).data('obj') ? change_captcha($(this).data('obj')) : change_captcha()
    });

    // enterToEvent
    $('body').on('keyup', '[data-toggle=enterToEvent][data-obj][data-obj-event]', function(e) {
        enterToEvent(e, $(this).data('obj'), $(this).data('obj-event'))
    });

    // checkAll
    $('body').on('click', '[data-toggle=checkAll]', function() {
        checkAll($(this).parents('form'))
    });

    // checkSingle
    $('body').on('click', '[data-toggle=checkSingle]', function() {
        checkSingle($(this).parents('form'))
    });

    //Change Localtion
    $("[data-location]").on("click", function() {
        if (window.location.origin + $(this).data("location") != window.location.href) {
            locationReplace($(this).data("location"))
        }
    });

    // modalShowByObj
    $('body').on('click', '[data-toggle=modalShowByObj]', function(e) {
        e.preventDefault();
        var obj = $(this).data('obj') ? $(this).data('obj') : this,
            callback = $(this).data('callback');
        callback ? modalShowByObj(obj, callback) : modalShowByObj(obj);
    });

    // maxLength for textarea
    $("textarea").on("input propertychange", function() {
        var a = $(this).prop("maxLength");
        if (!a || "number" != typeof a) {
            var a = $(this).attr("maxlength"),
                b = $(this).val();
            b.length > a && $(this).val(b.substr(0, a))
        }
    });

    // Alerts
    $("[data-dismiss=alert]").on("click", function() {
        $(this).is(".close") && $(this).parent().remove()
    });

    // Chỉ cho gõ ký tự dạng số ở input có class number
    $('body').on('input', '.number', function() {
        $(this).val($(this).val().replace(/[^0-9]/gi, ''))
    });

    // Chỉ cho gõ các ký tự [a-zA-Z0-9_] ở input có class alphanumeric
    $('body').on('input', '.alphanumeric', function() {
        $(this).val($(this).val().replace(/[^a-zA-Z0-9\_]/gi, ''))
    });

    // Không cho xuống dòng
    $('body').on('input', '.nonewline', function () {
        var val = $(this).val().replace(/\n$/gi, '');
        $(this).val(val.replace(/\s*\n\s*/gi, ' '))
    });

    // uncheck khi click vào radio nếu radio đang ở trạng thái checked
    $('body').on("click mousedown", 'input[type=radio].uncheckRadio, .uncheckRadio input[type=radio]', function() {
        var c;
        return function(i) {
            c = "click" == i.type ? !c || (this.checked = !1) : this.checked
        }
    }());

    // OpenID
    $("#openidBt").on("click", function(e) {
        e.preventDefault();
        openID_result();
    });

    // Xử lý các trường hợp Oauth cross-domain
    const oauthRes = document.querySelector('#openidResult');
    if (oauthRes) {
        const ssoDomain = oauthRes.getAttribute('data-sso-domain');
        if (!!ssoDomain) {
            window.addEventListener('message', (event) => {
                if (event.origin !== ssoDomain) {
                    return false;
                }
                if (event.data == 'nv.reload') {
                    location.reload();
                }
            }, false);
        }
    }

    // Đăng nhập bằng OpenID
    $('body').on('click', '[data-toggle=openID_load]', function(e) {
        e.preventDefault();
        if (isInAppBrowser() || isAppleDevice()) {
            window.location.href = $(this).attr('href');
            return;
        }
        nv_open_browse($(this).attr('href'), "NVOPID", 550, 500, "resizable=no,scrollbars=1,toolbar=no,location=no,titlebar=no,menubar=0,location=no,status=no");
    });

    // Nút chia sẻ mạng xã hội, mở cửa sổ chia sẻ của nền tảng mà không cần nạp SDK
    $('body').on('click', '[data-toggle="nv-social-share"]', function(e) {
        e.preventDefault();

        const url = encodeURIComponent($(this).data('url') || window.location.href);
        const title = encodeURIComponent($(this).data('title') || document.title);
        let shareUrl = '';

        switch ($(this).data('platform')) {
            case 'facebook':
                shareUrl = 'https://www.facebook.com/sharer/sharer.php?u=' + url;
                break;
            case 'x':
            case 'twitter':
                shareUrl = 'https://x.com/intent/post?text=' + title + '&url=' + url;
                break;
            case 'linkedin':
                shareUrl = 'https://www.linkedin.com/shareArticle?mini=true&url=' + url + '&title=' + title;
                break;
            case 'reddit':
                shareUrl = 'https://www.reddit.com/submit?url=' + url + '&title=' + title;
                break;
            default:
                return;
        }

        window.open(shareUrl, '_blank', 'scrollbars=0,resizable=1,menubar=0,left=100,top=100,width=550,height=440,toolbar=0,status=0');
    });

    // Tăng giảm cỡ chữ vùng đọc bài, ghi nhớ lựa chọn cho các bài sau
    const readArea = $('[data-area="nv-read-area"]');
    const fontBtns = $('[data-toggle="nv-font-size"]');
    if (readArea.length && fontBtns.length) {
        const fontScales = [0.875, 1, 1.125, 1.25, 1.375];
        const fontDefault = 1;
        let fontLevel = fontDefault;
        try {
            const saved = fontScales.indexOf(parseFloat(localStorage.getItem('nvFontScale')));
            if (saved >= 0) {
                fontLevel = saved;
            }
        } catch (e) {}

        const fontApply = () => {
            readArea.each(function() {
                this.style.setProperty('--nv-font-scale', fontScales[fontLevel]);
            });
            fontBtns.each(function() {
                const step = parseInt($(this).data('step'));
                const disabled = (step < 0 && fontLevel === 0) || (step > 0 && fontLevel === fontScales.length - 1) || (step === 0 && fontLevel === fontDefault);
                $(this).attr('aria-disabled', disabled ? 'true' : 'false');
            });
        };
        fontApply();

        fontBtns.on('click', function() {
            if ($(this).attr('aria-disabled') === 'true') {
                return;
            }
            const step = parseInt($(this).data('step'));
            fontLevel = step === 0 ? fontDefault : Math.min(Math.max(fontLevel + step, 0), fontScales.length - 1);
            fontApply();
            try {
                localStorage.setItem('nvFontScale', fontScales[fontLevel]);
            } catch (e) {}
        });
    }
});

$(window).on('load', function() {
    // Nếu có recaptcha thì load API. Recaptcha 2 hoặc 3 chỉ hỗ trợ 1 trong 2
    if ($('[data-toggle=recaptcha]').length || $("[data-recaptcha2]").length) {
        reCaptcha2ApiLoad();
    } else if ($("[data-recaptcha3]").length) {
        reCaptcha3ApiLoad();
    }
    // Nếu có turnstile thì load API
    if ($('[data-toggle=turnstile]').length || $("[data-turnstile]").length) {
        turnstileApiLoad();
    }
});

;
/**
 * NukeViet Content Management System
 * @version 5.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2026 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

'use strict';

/**
 * Tạo thẻ báo lỗi cho các trường dữ liệu trong form khi valid
 *
 * @param {JQuery} ipt
 * @param {Object} data Bắt buộc có các thuộc tính: errType
 * @param {String} message
 * @returns {JQuery}
 */
function _make_check_invalid(ipt, data, message) {
    const form = ipt.closest('form');
    const iptGroup = ipt.parent();
    const hasInputGroup = iptGroup.length && iptGroup.is('.input-group');
    let element = ipt.next();
    if (element.is('label')) {
        // Dạng form-check
        element = element.next();
    } else if (hasInputGroup) {
        element = iptGroup.next();
    }

    // Thẻ sẽ tạo báo lỗi sau đó
    let eleBeforeInvalid = ipt.next().is('label') ? ipt.next() : ipt;
    if (hasInputGroup) {
        eleBeforeInvalid = iptGroup;
    }

    if (!element.length || (!element.is('.invalid-feedback') && !element.is('.invalid-tooltip'))) {
        element = $(`<div class="invalid-${data.errType}"></div>`).insertAfter(eleBeforeInvalid);
        element.data('error-mess', '');
    } else if (element.data('error-mess') === undefined) {
        // Lưu chữ gốc trong markup trước khi ghi đè thông báo
        element.data('error-mess', element.text());
    }
    element.text(message);
    if (data.type === 'editor' || !ipt.attr('name')) {
        // Trình soạn thảo và tệp tải lên
        ipt.addClass('is-invalid');
    } else {
        // Các loại input khác
        $(_get_input_name(ipt), form).addClass('is-invalid');
    }
    hasInputGroup && iptGroup.addClass('is-invalid');

    return element;
}

/**
 * Kiểm tra từng input trong form
 *
 * @param {JQuery} ipt
 * @param {String | undefined | null} customMess Thông báo tùy chỉnh hay mặc định
 * @param {"editor" | undefined | null} specialType Kiểu đăc biệt ví dụ như trình soạn thảo
 * @returns {JQuery | null}
 */
function _check_invalid(ipt, customMess, specialType) {
    let baseIpt = ipt;
    if (typeof specialType === 'string') {
        if (specialType === 'editor') {
            ipt = ipt.closest('[data-valid]');
        }
    }

    if (ipt.is('.is-invalid')) {
        return;
    }

    // Xác định custom message
    let elErr = ipt.next();
    let errMess = '';
    if (ipt.data('error-mess') && ipt.data('error-mess').length > 0) {
        errMess = ipt.data('error-mess');
    } else {
        if (elErr.is('label')) {
            // Dạng form-check
            elErr = elErr.next();
        }
        if (elErr.length == 1 && (elErr.is('.invalid-feedback') || elErr.is('.invalid-tooltip'))) {
            // Chỉ lưu chữ gốc của thẻ một lần, tránh lấy nhầm thông báo tự sinh của lần kiểm tra trước
            if (elErr.data('error-mess') === undefined) {
                elErr.data('error-mess', elErr.text());
            }
            errMess = elErr.data('error-mess');
        }
    }

    const valid = {
        type: ($(ipt).data('valid') || $(ipt).attr('type') || 'text').toLowerCase(),
        empty: $(ipt).data('empty') !== undefined ? $(ipt).data('empty') : '',
        allowedEmpty: !!$(ipt).data('allowed-empty'),
        // Min và max radio, checkbox - số lượng chọn
        min: $(ipt).data('min') !== undefined ? $(ipt).data('min') : 1,
        max: $(ipt).data('max') !== undefined ? $(ipt).data('max') : 1,
        // Length dành cho kiểu text
        minLen: $(ipt).attr('minlength') !== undefined ? parseFloat($(ipt).attr('minlength')) : -1,
        maxLen: $(ipt).attr('maxlength') !== undefined ? parseFloat($(ipt).attr('maxlength')) : -1,
        // Khoảng giá trị cho số
        minValue: $(ipt).data('min-value') !== undefined ? parseFloat($(ipt).data('min-value')) : null,
        maxValue: $(ipt).data('max-value') !== undefined ? parseFloat($(ipt).data('max-value')) : null,
        // Khoảng ngày cho kiểu date
        minDate: $(ipt).data('min-date') || '',
        maxDate: $(ipt).data('max-date') || '',
        errMess: errMess.length > 0 ? errMess : null,
        errType: $(ipt).data('error-type') || 'tooltip',
        pattern: $(ipt).attr('data-pattern') || '',
        callback: $(ipt).attr('data-valid-callback') || ''
    };
    if (valid.type === 'editor') {
        valid.editorId = baseIpt.attr('id');
        valid.editorTextarea = baseIpt;
    }
    const form = ipt.closest('form');
    if (customMess && customMess.length > 0) {
        return _make_check_invalid(ipt, valid, customMess);
    }
    // Check bắt buộc với thẻ select, kể cả select nhiều lựa chọn trả về mảng hoặc null
    if (!valid.allowedEmpty && ipt.is('select')) {
        const selVal = ipt.val();
        if (selVal === null || selVal === '' || (Array.isArray(selVal) && selVal.length === 0)) {
            return _make_check_invalid(ipt, valid, valid.errMess || nv_required);
        }
    }
    // Check bắt buộc và độ dài dạng nhập
    if (valid.type == 'email' || valid.type == 'text' || valid.type == 'password' || valid.type == 'phone' || valid.type == 'tel') {
        const sVal = trim(ipt.val());
        const isEmpty = sVal == valid.empty;
        if (!valid.allowedEmpty && isEmpty) {
            return _make_check_invalid(ipt, valid, valid.errMess || nv_required);
        }
        // Độ dài chỉ xét khi đã có giá trị, trường được phép rỗng nếu đã nhập vẫn phải đúng độ dài
        if (!isEmpty && (
            (valid.minLen >= 0 && sVal.length < valid.minLen) ||
            (valid.maxLen >= 0 && sVal.length > valid.maxLen)
        )) {
            let mess = nv_required;
            if (valid.minLen >= 0 && valid.maxLen >= 0) {
                if (valid.minLen == valid.maxLen) {
                    mess = nv_exactlength.replace('{0}', valid.minLen);
                } else {
                    mess = nv_rangelength.replace('{0}', valid.minLen).replace('{1}', valid.maxLen);
                }
            } else if (valid.minLen >= 0) {
                mess = nv_minlength.replace('{0}', valid.minLen);
            } else if (valid.maxLen >= 0) {
                mess = nv_maxlength.replace('{0}', valid.maxLen);
            }
            return _make_check_invalid(ipt, valid, valid.errMess || mess);
        }
    }
    // Check bắt buộc dạng chọn checkbox, radio trên item cuối của cùng nhóm name
    if ((valid.type === 'radio' || valid.type === 'checkbox')) {
        const checked = $(_get_input_name(ipt), form).filter(':checked').length;
        if (checked < valid.min || checked > valid.max) {
            let mess;
            if (valid.min < 1) {
                mess = nv_maxcheck.replace('{0}', valid.max);
            } else if (valid.max < 1) {
                mess = nv_mincheck.replace('{0}', valid.min);
            } else {
                mess = nv_rangecheck.replace('{0}', valid.min).replace('{1}', valid.max);
            }
            return _make_check_invalid(ipt, valid, valid.errMess || mess);
        }
    }
    // Check email, bỏ qua khi rỗng và được phép rỗng
    if (valid.type == 'email' && !(valid.allowedEmpty && trim(ipt.val()) === valid.empty) && !nv_mailfilter.test(trim(ipt.val()))) {
        return _make_check_invalid(ipt, valid, valid.errMess || nv_email);
    }
    // Check regex qua data-pattern, bỏ qua khi rỗng và được phép rỗng
    if (valid.pattern.length > 0 && !(valid.allowedEmpty && trim(ipt.val()) === valid.empty)) {
        let regex = null;
        try {
            const matches = valid.pattern.match(/^\/(.*)\/([gimsuy]*)$/);
            regex = matches ? new RegExp(matches[1], matches[2]) : new RegExp(valid.pattern);
        } catch (e) {
            // Biểu thức viết theo cú pháp PHP có thể không hợp lệ trong JS,
            // bỏ qua ở đây và để máy chủ kiểm tra thay vì làm hỏng cả form
            regex = null;
        }
        if (regex && !regex.test(ipt.val())) {
            return _make_check_invalid(ipt, valid, valid.errMess || nv_required);
        }
    }

    // Check khoảng giá trị số qua data-min-value, data-max-value
    if (valid.minValue !== null || valid.maxValue !== null) {
        const sNum = trim(ipt.val()).replace(',', '.');
        if (!(valid.allowedEmpty && sNum === valid.empty)) {
            const num = parseFloat(sNum);
            if (isNaN(num) ||
                (valid.minValue !== null && num < valid.minValue) ||
                (valid.maxValue !== null && num > valid.maxValue)
            ) {
                return _make_check_invalid(ipt, valid, valid.errMess || nv_required);
            }
        }
    }

    // Check khoảng ngày qua data-min-date, data-max-date
    if (valid.minDate.length > 0 || valid.maxDate.length > 0) {
        const sDate = trim(ipt.val());
        if (!(valid.allowedEmpty && sDate === valid.empty)) {
            const cur = _parse_post_date(sDate);
            const from = _parse_post_date(valid.minDate);
            const to = _parse_post_date(valid.maxDate);
            if (cur === null || (from !== null && cur < from) || (to !== null && cur > to)) {
                return _make_check_invalid(ipt, valid, valid.errMess || nv_required);
            }
        }
    }
    // Check hàm kiểm tra riêng khai báo qua data-valid-callback
    if (valid.callback.length > 0 && !(valid.allowedEmpty && trim(ipt.val()) === valid.empty)) {
        if (typeof window[valid.callback] === 'function' && !window[valid.callback](ipt.val(), ipt)) {
            return _make_check_invalid(ipt, valid, valid.errMess || nv_required);
        }
    }
    // Check trình soạn thảo
    if (valid.type == 'editor') {
        if (window.nveditor && window.nveditor[valid.editorId]) {
            // Trường hợp có trình soạn thảo được render ra
            const editor = window.nveditor[valid.editorId];
            if (editor.getData().trim().length < 1) {
                return _make_check_invalid(ipt, valid, valid.errMess || nv_required);
            }
        } else if (trim(valid.editorTextarea.val()).length < 1) {
            // Trường hợp không có quyền sử dụng trình soạn thảo, chỉ có textarea
            return _make_check_invalid(ipt, valid, valid.errMess || nv_required);
        }
    }
    // Check file
    if (valid.type == 'file') {
        const fileInput = $(ipt)[0];

        // Kiểm tra xem có file nào được chọn không
        if (!fileInput.files || fileInput.files.length === 0) {
            return _make_check_invalid(ipt, valid, valid.errMess || nv_required);
        }
    }
}

/**
 * Đổi chuỗi ngày theo định dạng nhập liệu của site thành số để so sánh
 * Thứ tự ngày, tháng, năm lấy từ nv_jsdate_post theo cấu hình
 *
 * @param {String} value
 * @returns {Number | null} Dạng yyyymmdd, null nếu không đọc được
 */
function _parse_post_date(value) {
    if (typeof value !== 'string' || value.length < 1) {
        return null;
    }
    const parts = value.split(/[^0-9]+/).filter((s) => s.length > 0);
    if (parts.length < 3) {
        return null;
    }
    const format = (typeof nv_jsdate_post !== 'undefined' ? nv_jsdate_post : 'dd/mm/yyyy').toLowerCase();
    const order = format.split(/[^a-z]+/).filter((s) => s.length > 0);
    const pos = {
        d: order.indexOf('dd'),
        m: order.indexOf('mm'),
        y: order.indexOf('yyyy')
    };
    // Định dạng lạ thì quay về mặc định ngày, tháng, năm
    const d = parseInt(parts[pos.d >= 0 ? pos.d : 0], 10);
    const m = parseInt(parts[pos.m >= 0 ? pos.m : 1], 10);
    const y = parseInt(parts[pos.y >= 0 ? pos.y : 2], 10);
    if (isNaN(d) || isNaN(m) || isNaN(y)) {
        return null;
    }

    return y * 10000 + m * 100 + d;
}

/**
 * Xác định selector gom mọi thẻ input cùng thuộc một trường dữ liệu
 *
 * Phân loại theo nội dung cặp ngoặc vuông cuối cùng của name, không theo số lượng ngoặc:
 * - Rỗng hoặc là số thứ tự thì các thẻ là phần tử của cùng một mảng, phải gom
 *   lại theo tiền tố. Ví dụ gender[], option[5] và option[6], hay
 *   custom_fields[so_thich][].
 * - Là khóa chữ thì đó là một trường riêng đặt trong namespace, chỉ gom chính
 *   nó. Ví dụ custom_fields[noi_cong_tac] hay message[vi].
 *
 * @param {JQuery} ipt
 * @returns {String}
 */
function _get_input_name(ipt) {
    const name = ipt.attr('name');
    const matches = name.match(/^(.*)\[([^\]]*)\]$/);

    if (!matches) {
        return `[name="${name}"]`;
    }
    if (matches[2] === '' || /^[0-9]+$/.test(matches[2])) {
        return `[name^="${matches[1]}["]`;
    }

    return `[name="${name}"]`;
}

/**
 * Focus vào input bị lỗi đầu tiên trong form hoặc input chỉ định
 *
 * @param {JQuery} form
 * @param {JQuery | undefined} ipt
 * @returns {Boolean}
 */
function _focus_error(form, ipt) {
    const invalid = form.find('.is-invalid').first();
    if (invalid.length < 1) {
        return true;
    }
    const type = (invalid.attr('type') || 'text').toLowerCase();
    if (type !== 'radio' && type !== 'checkbox') {
        invalid.focus();
    } else {
        const rect = invalid[0].getBoundingClientRect();
        if (rect.top < 0 || rect.bottom > window.innerHeight) {
            invalid[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
    return false;
}

/**
 * Reset trạng thái validate của input, trả về trạng thái không có lỗi hoặc success
 *
 * @param { JQuery<HTMLElement> } ipt
 * @returns
 */
function nv_validate_reset(ipt) {
    const form = ipt.closest('form');
    if (form.length < 1 || (!form.is('[data-toggle="ajax-form"]') && !form.is('[data-precheck="nv_precheck_form"]'))) {
        return;
    }
    const type = (ipt.attr('type') || 'text').toLowerCase();

    if (type === 'radio' || type === 'checkbox') {
        $(_get_input_name(ipt), form).removeClass('is-invalid is-valid');
        return;
    } else if (ipt.is('select')) {
        ipt.removeClass('is-invalid is-valid');
        if (ipt.parent().is('.input-group')) {
            ipt.parent().removeClass('is-invalid is-valid');
        }
    } else {
        let pr = ipt.parent();
        let prAlso = ipt.parent().is('.input-group');
        ipt.removeClass('is-invalid is-valid');
        if (prAlso) pr.removeClass('is-invalid is-valid');
    }
}

/**
 * Hiển thị trạng thái lỗi validate của input
 *
 * @param { JQuery<HTMLElement> } ipt
 * @returns
 */
function nv_validate_show(ipt, mess, type) {
    return _make_check_invalid(ipt, {errType: (type || 'feedback')}, mess);
}

/**
 * Hàm kiểm tra validate form trước khi submit mặc định
 *
 * @param {HTMLElement | JQuery} form
 * @returns {Boolean}
 */
function nv_precheck_form(form) {
    if (!(form instanceof jQuery)) {
        form = $(form);
    }

    $('.is-invalid', form).removeClass('is-invalid');
    $('.is-valid', form).removeClass('is-valid');
    $('.invalid-tooltip, .valid-feedback', form).text('');

    const processedNames = new Set();
    // Input thông thường theo bootstrap
    $('[data-valid][name]:visible', form).each(function() {
        const ipt = $(this);
        const sName = _get_input_name(ipt);
        if (processedNames.has(sName)) {
            return;
        }
        processedNames.add(sName);
        _check_invalid($(sName, form).last());
    });
    // Các cấu trúc đặc biệt như trình soạn thảo
    $('[data-valid="editor"][data-name]:visible', form).each(function() {
        const ipt = $(this);
        const sName = `[name="${ipt.data('name')}"]`;
        if (processedNames.has(sName)) {
            return;
        }
        processedNames.add(sName);
        _check_invalid($(sName, form).last(), null, ipt.data('valid'));
    });
    // Vùng tải tệp, hợp lệ khi danh sách có ít nhất một tệp
    $('[data-valid="filelist"][data-name]:visible', form).each(function() {
        const box = $(this);
        if (box.data('allowed-empty') || $(`[name^="${box.data('name')}"]`, box).length > 0) {
            return;
        }
        _make_check_invalid(box, {
            errType: box.data('error-type') || 'feedback'
        }, box.data('error-mess') || nv_required);
    });

    return _focus_error(form);
}

// Nhận kết quả đăng nhập Oauth từ cửa sổ popup
window.addEventListener('message', function(event) {
    if (event.origin !== location.origin) {
        return;
    }
    const data = event.data;
    if (data && data.type === 'oauthLoginCallback') {
        $('#openidResult')
            .attr('data-redirect', data.redirect)
            .attr('data-result', data.result)
            .html(data.message)
            .addClass(data.statusClass);
        $('#openidBt').trigger('click');
    }
});

$(function() {
    // Đồng hồ
    const sClock = $('#site-digital-clock');
    if (sClock.length) {
        setInterval(() => {
            nv_my_dst && nv_is_dst() && (nv_my_ofs += 1);
            const newDate = new Date();
            newDate.setHours(newDate.getHours() + (newDate.getTimezoneOffset() / 60) + nv_my_ofs);
            sClock.text(nv_format_date(sClock.data('format'), newDate));
        }, 1000);
    }

    // Thanh menu ngang mặc định
    const menu = $('[data-toggle="main-nav"]');
    if (menu.length == 1) {
        const buildMenu = () => {
            const iExpanded = $('[data-toggle="item-expanded"]', menu);
            menu.removeClass('processed has-expanded no-expanded');
            $('[data-toggle="item-lev-1"]', menu).removeClass('d-none');
            $('[data-toggle="submenu"]', menu).removeClass('submenu-end');
            iExpanded.find('ul').remove();
            if (nukeviet.isMScreen()) {
                return;
            }

            const expandWidth = iExpanded.innerWidth();
            let menuWidth = menu.innerWidth();
            let expanded = false;
            let sWidth = 0;
            $('[data-toggle="item-lev-1"]', menu).each(function() {
                sWidth += $(this).innerWidth();
                if (sWidth > menuWidth) {
                    expanded = true;
                }
            });
            if (!expanded) {
                menu.addClass('processed no-expanded');
                return;
            }

            const stacks = [];
            menuWidth = menu.innerWidth() - expandWidth;
            sWidth = 0;
            $('[data-toggle="item-lev-1"]', menu).each(function() {
                sWidth += $(this).innerWidth();
                if (sWidth > menuWidth) {
                    stacks.push($(this).clone());
                    $(this).addClass('d-none');
                }
            });
            menu.addClass('processed has-expanded');
            const mExpanded = $('<ul data-toggle="submenu"></ul>');
            stacks.forEach((item) => {
                mExpanded.append(item);
            });
            iExpanded.append(mExpanded);

            // Bố trí lại vị trí các submenu
            $('[data-toggle="submenu"]', menu).each(function() {
                if (document.documentElement.dir === 'rtl') {
                    if (this.getBoundingClientRect().left < 0) {
                        $(this).addClass('submenu-end');
                    }
                } else if (this.getBoundingClientRect().right > document.documentElement.clientWidth) {
                    $(this).addClass('submenu-end');
                }
            });
        };
        let timer = null;

        $(window).on('resize', function() {
            clearTimeout(timer);
            timer = setTimeout(buildMenu, 50);
        });
        buildMenu();

        // Nút mở menu con dùng được bằng bàn phím
        $('[data-toggle="subtg"]', menu).on('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                $(this).trigger('click');
            }
        });

        // Ẩn hiện submenu trên mobile
        $('[data-toggle="subtg"]', menu).on('click', function(e) {
            e.preventDefault();
            if (!nukeviet.isMScreen()) {
                return;
            }

            const btn = $(this);
            const pMenu = btn.closest('li');
            const sMenu = $('> ul:first', pMenu);

            if (pMenu.is('.opening') || pMenu.is('.closing') || sMenu.length !== 1) {
                return;
            }
            if (pMenu.is('.open')) {
                // Thu gọn
                pMenu.addClass('closing');
                sMenu[0].style.height = sMenu[0].scrollHeight + "px";
                setTimeout(() => {
                    sMenu[0].style.height = 0;
                }, 1);
                setTimeout(() => {
                    pMenu.removeClass('closing open');
                    sMenu[0].style.height = null;
                }, 150);
                return;
            }
            // Mở rộng
            pMenu.addClass('opening');
            sMenu[0].style.height = sMenu[0].scrollHeight + "px";
            setTimeout(() => {
                pMenu.addClass('open').removeClass('opening');
                sMenu[0].style.height = null;
            }, 150);
        });
    }

    // Thanh breadcrumbs: ẩn bớt cấp trên vào nút "...", cắt ngắn item cuối để giữ cấp cha gần nhất
    const brcb = $('[data-toggle="breadcrumbs"]');
    if (brcb.length == 1) {
        const brcbWrap = brcb.closest('.site-breadcrumbs');
        const brcbList = $('[data-toggle="breadcrumbs-list"]', brcb);
        const brcbMore = $('[data-toggle="breadcrumbs-more"]', brcb);
        const brcbMenu = $('[data-toggle="breadcrumbs-menu"]', brcb);
        const brcbItems = $('[data-toggle="breadcrumbs-item"]', brcb);
        const brcbAncestors = brcbItems.slice(0, -1);
        const parentIdx = brcbAncestors.length - 1;
        const lastText = brcbItems.last().find('.site-breadcrumbs-text');
        const lastChars = Array.from(lastText.text());
        const minChars = 20;
        let brcbWidth = 0;

        // Các item đang hiển thị có nằm vừa trong thanh không
        const brcbFits = () => {
            let start = Infinity;
            let end = -Infinity;
            brcbList.children(':not(.d-none)').each(function() {
                const rect = this.getBoundingClientRect();
                start = Math.min(start, rect.left);
                end = Math.max(end, rect.right);
            });
            return (end - start) <= brcbList[0].clientWidth + 0.5;
        };

        // Hiển thị item cuối với số ký tự cho trước
        const setLastText = (length) => {
            if (length >= lastChars.length) {
                lastText.text(lastChars.join(''));
                return;
            }
            lastText.text(lastChars.slice(0, length).join('').trimEnd() + '…');
        };

        // Đưa một cấp trên vào danh sách bị ẩn
        const hideAncestor = (idx) => {
            brcbAncestors.eq(idx).addClass('d-none');
            brcbMore.removeClass('d-none');
        };

        const buildBreadcrumbs = () => {
            const dropdown = bootstrap.Dropdown.getInstance($('[data-bs-toggle="dropdown"]', brcbMore)[0]);
            dropdown && dropdown.hide();

            brcbWidth = brcbList[0].clientWidth;
            brcbWrap.addClass('is-measuring');
            brcbItems.removeClass('d-none');
            brcbMore.addClass('d-none');
            brcbMenu.empty();
            setLastText(lastChars.length);

            if (!brcbFits()) {
                // Ẩn dần các cấp trên từ Trang chủ xuống, chừa lại cấp cha gần nhất
                for (let i = 0; i < parentIdx && !brcbFits(); i++) {
                    hideAncestor(i);
                }

                // Vẫn tràn thì cắt ngắn item cuối, không ít hơn minChars ký tự
                if (!brcbFits()) {
                    let fitted = false;
                    if (lastChars.length > minChars) {
                        setLastText(minChars);
                        if (brcbFits()) {
                            fitted = true;

                            // Tìm số ký tự lớn nhất còn vừa thanh
                            let low = minChars;
                            let high = lastChars.length - 1;
                            while (low < high) {
                                const mid = Math.ceil((low + high) / 2);
                                setLastText(mid);
                                if (brcbFits()) {
                                    low = mid;
                                } else {
                                    high = mid - 1;
                                }
                            }
                            setLastText(low);
                        }
                    }

                    // Cắt tối đa vẫn không đủ chỗ thì ẩn luôn cấp cha, item cuối để CSS tự cắt
                    if (!fitted) {
                        setLastText(lastChars.length);
                        hideAncestor(parentIdx);
                    }
                }

                brcbAncestors.filter('.d-none').each(function() {
                    const link = $('a', this);
                    brcbMenu.append($('<li></li>').append(
                        $('<a class="dropdown-item"></a>').attr('href', link.attr('href')).text(link.text())
                    ));
                });
            }
            brcbWrap.removeClass('is-measuring');
        };

        // Chỉ dựng lại khi chiều rộng thanh thay đổi (bỏ qua resize theo chiều dọc trên mobile)
        let brcbTimer = null;
        $(window).on('resize', function() {
            clearTimeout(brcbTimer);
            brcbTimer = setTimeout(() => {
                if (brcbList[0].clientWidth != brcbWidth) {
                    buildBreadcrumbs();
                }
            }, 50);
        });
        buildBreadcrumbs();

        // Font tải xong làm thay đổi chiều rộng chữ nên dựng lại
        if (document.fonts) {
            document.fonts.ready.then(buildBreadcrumbs);
        }
    }

    // Xử lý đóng các kiểu menu khi click ra bên ngoài
    if ($('[data-toggle="hmenu"]').length) {
        $(document).on('click', function(e) {
            if (nukeviet.isMScreen()) {
                return;
            }
            $('[data-toggle="hmenu"]').each(function() {
                if (this.contains(e.target)) {
                    return;
                }
                $('.hmenu-sub.show', this).each(function() {
                    bootstrap.Collapse.getOrCreateInstance(this, {
                        toggle: false
                    }).hide();
                });
            });
        });
    }

    // Xử lý đóng mở menu mobile
    const mainNavToggler = $('[data-toggle="toggle-main-nav"]');
    mainNavToggler.on('click', function(e) {
        e.preventDefault();
        const btn = $(this);
        const hd = $('[data-toggle="site-header"]');
        const body = document.getElementsByTagName('body')[0];

        if (hd.is('.showing') || hd.is('.hiding')) {
            return;
        }
        btn.toggleClass('active');
        if (hd.is('.show')) {
            // Ẩn
            hd.addClass('hiding');
            hd.data('backdrop').removeClass('show');

            setTimeout(() => {
                hd.removeClass('show showing hiding');
                hd.data('backdrop').remove();
                hd.data('backdrop', null);

                body.style.overflow = hd.data('body-overflow');
                body.style.paddingRight = hd.data('body-padding-right');
                if (body.getAttribute('style') === '') {
                    body.removeAttribute('style');
                }
            }, 300);
            return;
        }

        // Hiện
        const backDrop = $('<div class="site-header-backdrop fade"></div>');
        backDrop.on('click', function() {
            btn.trigger('click');
        });
        hd.addClass('showing');
        hd.after(backDrop);
        hd.data('backdrop', backDrop);

        hd.data('body-overflow', body.style.overflow);
        hd.data('body-padding-right', body.style.paddingRight);
        body.style.overflow = 'hidden';
        if (document.documentElement.scrollHeight > window.innerHeight) {
            body.style.paddingRight = nukeviet.getScrollbarWidth() + 'px';
        }

        setTimeout(() => {
            backDrop.addClass('show');
        }, 1);
        setTimeout(() => {
            hd.addClass('show').removeClass('showing');
        }, 300);
    });
    $(window).on('resize', function() {
        // Đang mở menu mobile mà resize thì tự đóng
        if (mainNavToggler.is('.active') && !nukeviet.isMScreen()) {
            mainNavToggler.trigger('click');
        }
    });

    // Google map
    $('.company-map-modal').on('show.bs.modal', function() {
        if (!$('iframe', this).length) {
            $('.modal-body', this).html('<iframe class="w-100 fh-300" frameborder="0" src="' + $(this).data('src') +'" allowfullscreen></iframe>')
        }
    });

    // QR-code
    $('[data-toggle="siteQrCode"').on('show.bs.dropdown', function(e) {
        const btn = $(e.target);
        const ctn = btn.closest('.dropup');
        if (btn.data('load') != 'no') {
            return;
        }
        btn.data('load', 'loading');
        const img = new Image;
        $(img).on('load', function() {
            $('img', ctn).attr('src', img.src);
            $('.loader', ctn).addClass('d-none');
            btn.data('load', 'yes');
        });
        img.src = nv_base_siteurl + "index.php?second=qr&u=" + encodeURIComponent($(btn).data("url"));
    });

    // Đổi kiểu giao diện
    $('[data-toggle="siteThemeModeChange"]').on('click', function(e) {
        e.preventDefault();
        window.location.href = $(this).data('type');
    });

    // Tooltip mặc định của block: Ảnh + Mô tả
    ([...document.querySelectorAll('[data-toggle="tooltipArticle"]')].map(tipEl => new bootstrap.Tooltip(tipEl, {
        boundary: document.body,
        container: 'body',
        html: true,
        trigger: 'hover',
        title: () => {
            let html = '';
            if ($(tipEl).data('img') != '') {
                html += '<div class="img"><div class="img-inner"><img src="' + $(tipEl).data('img') + '" alt="' + $(tipEl).data('alt') + '"></div></div>';
            }
            html += '<div class="tip-body">' + $(tipEl).data('hometext') + '</div>';
            return html;
        },
        template: '<div class="tooltip tooltip-block-articles" role="tooltip"><div class="tooltip-arrow"></div><div class="tooltip-inner"></div></div>'
    })));

    // Xử lý các form ajax mặc định
    $('body').on('submit', '[data-toggle="ajax-form"]', function(e) {
        e.preventDefault();

        const form = $(this);
        if (!_focus_error(form)) {
            return;
        }

        $('.is-invalid', form).removeClass('is-invalid');
        $('.is-valid', form).removeClass('is-valid');

        if (typeof(CKEDITOR) !== 'undefined') {
            for (let instance in CKEDITOR.instances) {
                CKEDITOR.instances[instance].updateElement();
                CKEDITOR.instances[instance].setReadOnly(true);
            }
        }

        const formInfo = $('[data-area="info"]', form);
        const formElements = $('[data-area="form"]', form);
        const formTypeInfo = (formInfo.length == 1 && formElements.length == 1);

        const processSuccess = (respon) => {
            if (respon.status == 'OK' || respon.status == 'ok' || respon.status == 'success') {
                // Callback tùy biến ưu tiên cao nhất
                let cb;
                const callback = form.data('callback');
                if ('function' === typeof callback) {
                    cb = callback(respon, form);
                } else if ('string' == typeof callback && "function" === typeof window[callback]) {
                    cb = window[callback](respon, form);
                }
                if (cb === 0 || cb === false) {
                    return;
                }

                // Xử lý form có 2 vùng riêng biệt, info và form
                if (formTypeInfo) {
                    formChangeCaptcha(form);
                    formInfo.html(respon.mess)
                        .removeClass('alert-info alert-warning alert-danger alert-success')
                        .addClass(respon.warning ? 'alert-warning' : 'alert-success');

                    formElements.hide();

                    // Nếu đang cuộn quá thì phải cuộn trang lên để thấy thông báo
                    if (formInfo.offset().top < $(window).scrollTop() || formInfo.offset().top > $(window).scrollTop() + $(window).height()) {
                        $('html, body').animate({
                            scrollTop: formInfo.offset().top - 20
                        }, 200);
                    }

                    // Máy chủ trả timeout = 0 khi muốn giữ nguyên thông báo, không chuyển trang
                    const timeout = typeof respon.timeout === 'undefined' ? 6000 : respon.timeout;
                    if (timeout > 0) {
                        setTimeout(function() {
                            if (respon.redirect) {
                                window.location.href = respon.redirect;
                            } else {
                                location.reload();
                            }
                        }, timeout);
                    }
                    return;
                }

                let timeout = 0;
                if (respon.mess) {
                    nukeviet.toast(respon.mess, respon.warning ? 'warning' : 'success');
                    timeout = respon.timeout ? respon.timeout : 2000;
                }
                if (respon.redirect) {
                    setTimeout(() => {
                        window.location.href = respon.redirect;
                    }, timeout);
                } else if (respon.refresh) {
                    setTimeout(() => {
                        window.location.reload();
                    }, timeout);
                } else {
                    setTimeout(() => {
                        $('input, textarea, select, button', form).prop('disabled', false);
                        if (typeof(CKEDITOR) !== 'undefined') {
                            for (let instance in CKEDITOR.instances) {
                                CKEDITOR.instances[instance].setReadOnly(false);
                            }
                        }
                    }, 1000);
                }
                return;
            }
            // Gửi form thất bại, đổi captcha mới để người dùng nhập lại
            $('input, textarea, select, button', form).prop('disabled', false);
            formChangeCaptcha(form);
            if (respon.tab) {
                bootstrap.Tab.getOrCreateInstance(document.getElementById(respon.tab)).show();
            }
            if (respon.input) {
                const ipt = respon.input.includes('[') ? $('[name^="' + respon.input + '"]', form) : $('[name="' + respon.input + '"]', form);
                if (ipt.length) {
                    _check_invalid(ipt.last(), respon.mess);
                    _focus_error(form);
                    return;
                }
            }
            nukeviet.toast(respon.mess, 'error');
        };
        const processError = (xhr, text, err) => {
            $('input, textarea, select, button', form).prop('disabled', false);
            nukeviet.toast(err || text, 'error');
            console.log(xhr, text, err);
        };
        const ajOptions = {
            url: form.attr('action'),
            type: (form.attr('method') || 'POST').toUpperCase(),
            dataType: 'json',
            cache: false,
            success: processSuccess,
            error: processError
        };
        if (ajOptions.type === 'POST') {
            ajOptions.data = (new FormData(form[0]));
            ajOptions.processData = false;
            ajOptions.contentType = false;
        } else {
            ajOptions.data = form.serialize();
        }
        $('input, textarea, select, button', form).prop('disabled', true);
        $.ajax(ajOptions);
    });

    $(document).on('change keyup', '[data-valid]', function(e) {
        if (e.type === "keyup" && e.which === 13) {
            return;
        }
        nv_validate_reset($(this));
    });

    // Nút reset form
    $(document).on('click', '[data-toggle="nv-reset-form"]', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        if (form.length < 1) {
            return;
        }
        form[0].reset();
        formChangeCaptcha(form);

        // Reset trình soạn thảo
        $('textarea[id]', form).each(function() {
            if (window.nveditor && window.nveditor[this.id]) {
                window.nveditor[this.id].setData('');
            }
        });

        // Reset trạng thái validate
        $('.is-invalid, .is-valid', form).each(function() {
            nv_validate_reset($(this));
        });

        const formInfo = $('[data-area="info"]', form);
        const formElements = $('[data-area="form"]', form);
        const formTypeInfo = (formInfo.length == 1 && formElements.length == 1);
        // Reset riêng cho form có 2 vùng riêng biệt, info và form
        if (formTypeInfo) {
            formInfo.html(formInfo.data('default'))
                .removeClass('alert-success alert-warning alert-danger')
                .addClass('alert-info');
            formElements.show();
        }

        // Hàm reset riêng nếu có
        const resetExtend = form.data('reset-extend');
        if (resetExtend && typeof window[resetExtend] === 'function') {
            window[resetExtend](form);
        }
    });

    // Tooltip
    ([...document.querySelectorAll('[data-bs-toggle="tooltip"]')].map(tipEle => {
        const dataToggle = tipEle.getAttribute('data-toggle');
        if (!dataToggle || !dataToggle.startsWith('tooltip')) {
            new bootstrap.Tooltip(tipEle);
        }
    }));

    // Popover
    ([...document.querySelectorAll('[data-bs-toggle="popover"]')].map(popEle => new bootstrap.Popover(popEle)));

    // Default toasts
    ([...document.querySelectorAll('.toast')].map(toastEl => new bootstrap.Toast(toastEl)));
});

;
/**
 * NukeViet Content Management System
 * @version 5.x
 * @author VINADES.,JSC <contact@vinades.vn>
 * @copyright (C) 2009-2026 VINADES.,JSC. All rights reserved
 * @license GNU/GPL version 2 or any later version
 * @see https://github.com/nukeviet The NukeViet CMS GitHub project
 */

'use strict';

;
/*!
  * Bootstrap v5.3.9 (https://getbootstrap.com/)
  * Copyright 2011-2026 The Bootstrap Authors (https://github.com/twbs/bootstrap/graphs/contributors)
  * Licensed under MIT (https://github.com/twbs/bootstrap/blob/main/LICENSE)
  */
!function(t,e){"object"==typeof exports&&"undefined"!=typeof module?module.exports=e():"function"==typeof define&&define.amd?define(e):(t="undefined"!=typeof globalThis?globalThis:t||self).bootstrap=e()}(this,function(){"use strict";const t=new Map,e={set(e,i,n){t.has(e)||t.set(e,new Map);const s=t.get(e);s.has(i)||0===s.size?s.set(i,n):console.error(`Bootstrap doesn't allow more than one instance per element. Bound instance: ${Array.from(s.keys())[0]}.`)},get:(e,i)=>t.has(e)&&t.get(e).get(i)||null,remove(e,i){if(!t.has(e))return;const n=t.get(e);n.delete(i),0===n.size&&t.delete(e)}},i="transitionend",n=t=>(t&&window.CSS&&window.CSS.escape&&(t=t.replace(/#([^\s"#']+)/g,(t,e)=>`#${CSS.escape(e)}`)),t),s=t=>null==t?`${t}`:Object.prototype.toString.call(t).match(/\s([a-z]+)/i)[1].toLowerCase(),o=t=>{t.dispatchEvent(new Event(i))},r=t=>!(!t||"object"!=typeof t)&&(void 0!==t.jquery&&(t=t[0]),void 0!==t.nodeType),a=t=>r(t)?t.jquery?t[0]:t:"string"==typeof t&&t.length>0?document.querySelector(n(t)):null,l=t=>{if(!r(t)||0===t.getClientRects().length)return!1;const e="visible"===getComputedStyle(t).getPropertyValue("visibility"),i=t.closest("details:not([open])");if(!i)return e;if(i!==t){const e=t.closest("summary");if(e&&e.parentNode!==i)return!1;if(null===e)return!1}return e},c=t=>!t||t.nodeType!==Node.ELEMENT_NODE||!!t.classList.contains("disabled")||(void 0!==t.disabled?t.disabled:t.hasAttribute("disabled")&&"false"!==t.getAttribute("disabled")),h=t=>{if(!document.documentElement.attachShadow)return null;if("function"==typeof t.getRootNode){const e=t.getRootNode();return e instanceof ShadowRoot?e:null}return t instanceof ShadowRoot?t:t.parentNode?h(t.parentNode):null},d=()=>{},u=t=>{t.offsetHeight},f=()=>window.jQuery&&!document.body.hasAttribute("data-bs-no-jquery")?window.jQuery:null,p=[],m=()=>"rtl"===document.documentElement.dir,g=t=>{var e;e=()=>{const e=f();if(e){const i=t.NAME,n=e.fn[i];e.fn[i]=t.jQueryInterface,e.fn[i].Constructor=t,e.fn[i].noConflict=()=>(e.fn[i]=n,t.jQueryInterface)}},"loading"===document.readyState?(p.length||document.addEventListener("DOMContentLoaded",()=>{for(const t of p)t()}),p.push(e)):e()},_=(t,e=[],i=t)=>"function"==typeof t?t.call(...e):i,b=(t,e,n=!0)=>{if(!n)return void _(t);const s=(t=>{if(!t)return 0;let{transitionDuration:e,transitionDelay:i}=window.getComputedStyle(t);const n=Number.parseFloat(e),s=Number.parseFloat(i);return n||s?(e=e.split(",")[0],i=i.split(",")[0],1e3*(Number.parseFloat(e)+Number.parseFloat(i))):0})(e)+5;let r=!1;const a=({target:n})=>{n===e&&(r=!0,e.removeEventListener(i,a),_(t))};e.addEventListener(i,a),setTimeout(()=>{r||o(e)},s)},v=(t,e,i,n)=>{const s=t.length;let o=t.indexOf(e);return-1===o?!i&&n?t[s-1]:t[0]:(o+=i?1:-1,n&&(o=(o+s)%s),t[Math.max(0,Math.min(o,s-1))])},y=/[^.]*(?=\..*)\.|.*/,w=/\..*/,A=/::\d+$/,E={};let T=1;const C={mouseenter:"mouseover",mouseleave:"mouseout"},O=new Set(["click","dblclick","mouseup","mousedown","contextmenu","mousewheel","DOMMouseScroll","mouseover","mouseout","mousemove","selectstart","selectend","keydown","keypress","keyup","orientationchange","touchstart","touchmove","touchend","touchcancel","pointerdown","pointermove","pointerup","pointerleave","pointercancel","gesturestart","gesturechange","gestureend","focus","blur","change","reset","select","submit","focusin","focusout","load","unload","beforeunload","resize","move","DOMContentLoaded","readystatechange","error","abort","scroll"]);function x(t,e){return e&&`${e}::${T++}`||t.uidEvent||T++}function k(t){const e=x(t);return t.uidEvent=e,E[e]=E[e]||{},E[e]}function L(t,e,i=null){return Object.values(t).find(t=>t.callable===e&&t.delegationSelector===i)}function S(t,e,i){const n="string"==typeof e,s=n?i:e||i;let o=N(t);return O.has(o)||(o=t),[n,s,o]}function D(t,e,i,n,s){if("string"!=typeof e||!t)return;let[o,r,a]=S(e,i,n);if(e in C){const t=t=>function(e){if(!e.relatedTarget||e.relatedTarget!==e.delegateTarget&&!e.delegateTarget.contains(e.relatedTarget))return t.call(this,e)};r=t(r)}const l=k(t),c=l[a]||(l[a]={}),h=L(c,r,o?i:null);if(h)return void(h.oneOff=h.oneOff&&s);const d=x(r,e.replace(y,"")),u=o?function(t,e,i){return function n(s){const o=t.querySelectorAll(e);for(let{target:r}=s;r&&r!==this;r=r.parentNode)for(const a of o)if(a===r)return M(s,{delegateTarget:r}),n.oneOff&&P.off(t,s.type,e,i),i.apply(r,[s])}}(t,i,r):function(t,e){return function i(n){return M(n,{delegateTarget:t}),i.oneOff&&P.off(t,n.type,e),e.apply(t,[n])}}(t,r);u.delegationSelector=o?i:null,u.callable=r,u.oneOff=s,u.uidEvent=d,c[d]=u,t.addEventListener(a,u,o)}function $(t,e,i,n,s){const o=L(e[i],n,s);o&&(t.removeEventListener(i,o,Boolean(s)),delete e[i][o.uidEvent])}function I(t,e,i,n){const s=e[i]||{};for(const[o,r]of Object.entries(s))o.includes(n)&&$(t,e,i,r.callable,r.delegationSelector)}function N(t){return t=t.replace(w,""),C[t]||t}const P={on(t,e,i,n){D(t,e,i,n,!1)},one(t,e,i,n){D(t,e,i,n,!0)},off(t,e,i,n){if("string"!=typeof e||!t)return;const[s,o,r]=S(e,i,n),a=r!==e,l=k(t),c=l[r]||{},h=e.startsWith(".");if(void 0===o){if(h)for(const i of Object.keys(l))I(t,l,i,e.slice(1));for(const[i,n]of Object.entries(c)){const s=i.replace(A,"");a&&!e.includes(s)||$(t,l,r,n.callable,n.delegationSelector)}}else{if(!Object.keys(c).length)return;$(t,l,r,o,s?i:null)}},trigger(t,e,i){if("string"!=typeof e||!t)return null;const n=f();let s=null,o=!0,r=!0,a=!1;e!==N(e)&&n&&(s=n.Event(e,i),n(t).trigger(s),o=!s.isPropagationStopped(),r=!s.isImmediatePropagationStopped(),a=s.isDefaultPrevented());const l=M(new Event(e,{bubbles:o,cancelable:!0}),i);return a&&l.preventDefault(),r&&t.dispatchEvent(l),l.defaultPrevented&&s&&s.preventDefault(),l}};function M(t,e={}){for(const[i,n]of Object.entries(e))try{t[i]=n}catch(e){Object.defineProperty(t,i,{configurable:!0,get:()=>n})}return t}function j(t){if("true"===t)return!0;if("false"===t)return!1;if(t===Number(t).toString())return Number(t);if(""===t||"null"===t)return null;if("string"!=typeof t)return t;try{return JSON.parse(decodeURIComponent(t))}catch(e){return t}}function F(t){return t.replace(/[A-Z]/g,t=>`-${t.toLowerCase()}`)}const H={setDataAttribute(t,e,i){t.setAttribute(`data-bs-${F(e)}`,i)},removeDataAttribute(t,e){t.removeAttribute(`data-bs-${F(e)}`)},getDataAttributes(t){if(!t)return{};const e={},i=Object.keys(t.dataset).filter(t=>t.startsWith("bs")&&!t.startsWith("bsConfig"));for(const n of i){let i=n.replace(/^bs/,"");i=i.charAt(0).toLowerCase()+i.slice(1),e[i]=j(t.dataset[n])}return e},getDataAttribute:(t,e)=>j(t.getAttribute(`data-bs-${F(e)}`))};class W{static get Default(){return{}}static get DefaultType(){return{}}static get NAME(){throw new Error('You have to implement the static method "NAME", for each component!')}_getConfig(t){return t=this._mergeConfigObj(t),t=this._configAfterMerge(t),this._typeCheckConfig(t),t}_configAfterMerge(t){return t}_mergeConfigObj(t,e){const i=r(e)?H.getDataAttribute(e,"config"):{};return{...this.constructor.Default,..."object"==typeof i?i:{},...r(e)?H.getDataAttributes(e):{},..."object"==typeof t?t:{}}}_typeCheckConfig(t,e=this.constructor.DefaultType){for(const[i,n]of Object.entries(e)){const e=t[i],o=r(e)?"element":s(e);if(!new RegExp(n).test(o))throw new TypeError(`${this.constructor.NAME.toUpperCase()}: Option "${i}" provided type "${o}" but expected type "${n}".`)}}}class B extends W{constructor(t,i){super(),(t=a(t))&&(this._element=t,this._config=this._getConfig(i),e.set(this._element,this.constructor.DATA_KEY,this))}dispose(){e.remove(this._element,this.constructor.DATA_KEY),P.off(this._element,this.constructor.EVENT_KEY);for(const t of Object.getOwnPropertyNames(this))this[t]=null}_queueCallback(t,e,i=!0){b(t,e,i)}_getConfig(t){return t=this._mergeConfigObj(t,this._element),t=this._configAfterMerge(t),this._typeCheckConfig(t),t}static getInstance(t){return e.get(a(t),this.DATA_KEY)}static getOrCreateInstance(t,e={}){return this.getInstance(t)||new this(t,"object"==typeof e?e:null)}static get VERSION(){return"5.3.9"}static get DATA_KEY(){return`bs.${this.NAME}`}static get EVENT_KEY(){return`.${this.DATA_KEY}`}static eventName(t){return`${t}${this.EVENT_KEY}`}}const z=t=>{let e=t.getAttribute("data-bs-target");if(!e||"#"===e){let i=t.getAttribute("href");if(!i||!i.includes("#")&&!i.startsWith("."))return null;i.includes("#")&&!i.startsWith("#")&&(i=`#${i.split("#")[1]}`),e=i&&"#"!==i?i.trim():null}return e?e.split(",").map(t=>n(t)).join(","):null},R={find:(t,e=document.documentElement)=>[].concat(...Element.prototype.querySelectorAll.call(e,t)),findOne:(t,e=document.documentElement)=>Element.prototype.querySelector.call(e,t),children:(t,e)=>[].concat(...t.children).filter(t=>t.matches(e)),parents(t,e){const i=[];let n=t.parentNode.closest(e);for(;n;)i.push(n),n=n.parentNode.closest(e);return i},prev(t,e){let i=t.previousElementSibling;for(;i;){if(i.matches(e))return[i];i=i.previousElementSibling}return[]},next(t,e){let i=t.nextElementSibling;for(;i;){if(i.matches(e))return[i];i=i.nextElementSibling}return[]},focusableChildren(t){const e=["a","button","input","textarea","select","details","[tabindex]",'[contenteditable="true"]'].map(t=>`${t}:not([tabindex^="-"])`).join(",");return this.find(e,t).filter(t=>!c(t)&&l(t))},getSelectorFromElement(t){const e=z(t);return e&&R.findOne(e)?e:null},getElementFromSelector(t){const e=z(t);return e?R.findOne(e):null},getMultipleElementsFromSelector(t){const e=z(t);return e?R.find(e):[]}},q=(t,e="hide")=>{const i=`click.dismiss${t.EVENT_KEY}`,n=t.NAME;P.on(document,i,`[data-bs-dismiss="${n}"]`,function(i){if(["A","AREA"].includes(this.tagName)&&i.preventDefault(),c(this))return;const s=R.getElementFromSelector(this)||this.closest(`.${n}`);t.getOrCreateInstance(s)[e]()})},V=".bs.alert",K=`close${V}`,X=`closed${V}`;class Q extends B{static get NAME(){return"alert"}close(){if(P.trigger(this._element,K).defaultPrevented)return;this._element.classList.remove("show");const t=this._element.classList.contains("fade");this._queueCallback(()=>this._destroyElement(),this._element,t)}_destroyElement(){this._element.remove(),P.trigger(this._element,X),this.dispose()}static jQueryInterface(t){return this.each(function(){const e=Q.getOrCreateInstance(this);if("string"==typeof t){if(void 0===e[t]||t.startsWith("_")||"constructor"===t)throw new TypeError(`No method named "${t}"`);e[t](this)}})}}q(Q,"close"),g(Q);const Y='[data-bs-toggle="button"]';class U extends B{static get NAME(){return"button"}toggle(){this._element.setAttribute("aria-pressed",this._element.classList.toggle("active"))}static jQueryInterface(t){return this.each(function(){const e=U.getOrCreateInstance(this);"toggle"===t&&e[t]()})}}P.on(document,"click.bs.button.data-api",Y,t=>{t.preventDefault();const e=t.target.closest(Y);U.getOrCreateInstance(e).toggle()}),g(U);const G=".bs.swipe",J=`touchstart${G}`,Z=`touchmove${G}`,tt=`touchend${G}`,et=`pointerdown${G}`,it=`pointerup${G}`,nt={endCallback:null,leftCallback:null,rightCallback:null},st={endCallback:"(function|null)",leftCallback:"(function|null)",rightCallback:"(function|null)"};class ot extends W{constructor(t,e){super(),this._element=t,t&&ot.isSupported()&&(this._config=this._getConfig(e),this._startX=0,this._deltaX=0,this._supportPointerEvents=Boolean(window.PointerEvent),this._initEvents())}static get Default(){return nt}static get DefaultType(){return st}static get NAME(){return"swipe"}dispose(){P.off(this._element,G)}_start(t){this._deltaX=0,this._supportPointerEvents?this._eventIsPointerPenTouch(t)&&(this._startX=t.clientX):this._startX=t.touches[0].clientX}_end(t){this._eventIsPointerPenTouch(t)&&(this._deltaX=t.clientX-this._startX),this._handleSwipe(),_(this._config.endCallback)}_move(t){this._deltaX=t.touches&&t.touches.length>1?0:t.touches[0].clientX-this._startX}_handleSwipe(){const t=Math.abs(this._deltaX);if(t<=40)return;const e=t/this._deltaX;this._deltaX=0,e&&_(e>0?this._config.rightCallback:this._config.leftCallback)}_initEvents(){this._supportPointerEvents?(P.on(this._element,et,t=>this._start(t)),P.on(this._element,it,t=>this._end(t)),this._element.classList.add("pointer-event")):(P.on(this._element,J,t=>this._start(t)),P.on(this._element,Z,t=>this._move(t)),P.on(this._element,tt,t=>this._end(t)))}_eventIsPointerPenTouch(t){return this._supportPointerEvents&&("pen"===t.pointerType||"touch"===t.pointerType)}static isSupported(){return"ontouchstart"in document.documentElement||navigator.maxTouchPoints>0}}const rt=".bs.carousel",at=".data-api",lt="ArrowLeft",ct="ArrowRight",ht="next",dt="prev",ut="left",ft="right",pt=`slide${rt}`,mt=`slid${rt}`,gt=`keydown${rt}`,_t=`mouseenter${rt}`,bt=`mouseleave${rt}`,vt=`dragstart${rt}`,yt=`load${rt}${at}`,wt=`click${rt}${at}`,At="carousel",Et="active",Tt=".active",Ct=".carousel-item",Ot=Tt+Ct,xt={[lt]:ft,[ct]:ut},kt={interval:5e3,keyboard:!0,pause:"hover",ride:!1,touch:!0,wrap:!0},Lt={interval:"(number|boolean)",keyboard:"boolean",pause:"(string|boolean)",ride:"(boolean|string)",touch:"boolean",wrap:"boolean"};class St extends B{constructor(t,e){super(t,e),this._interval=null,this._activeElement=null,this._isSliding=!1,this.touchTimeout=null,this._swipeHelper=null,this._indicatorsElement=R.findOne(".carousel-indicators",this._element),this._addEventListeners(),this._config.ride===At&&this.cycle()}static get Default(){return kt}static get DefaultType(){return Lt}static get NAME(){return"carousel"}next(){this._slide(ht)}nextWhenVisible(){!document.hidden&&l(this._element)&&this.next()}prev(){this._slide(dt)}pause(){this._isSliding&&o(this._element),this._clearInterval()}cycle(){this._clearInterval(),this._updateInterval(),this._interval=setInterval(()=>this.nextWhenVisible(),this._config.interval)}_maybeEnableCycle(){this._config.ride&&(this._isSliding?P.one(this._element,mt,()=>this.cycle()):this.cycle())}to(t){const e=this._getItems();if(t>e.length-1||t<0)return;if(this._isSliding)return void P.one(this._element,mt,()=>this.to(t));const i=this._getItemIndex(this._getActive());if(i===t)return;const n=t>i?ht:dt;this._slide(n,e[t])}dispose(){this._swipeHelper&&this._swipeHelper.dispose(),super.dispose()}_configAfterMerge(t){return t.defaultInterval=t.interval,t}_addEventListeners(){this._config.keyboard&&P.on(this._element,gt,t=>this._keydown(t)),"hover"===this._config.pause&&(P.on(this._element,_t,()=>this.pause()),P.on(this._element,bt,()=>this._maybeEnableCycle())),this._config.touch&&ot.isSupported()&&this._addTouchEventListeners()}_addTouchEventListeners(){for(const t of R.find(".carousel-item img",this._element))P.on(t,vt,t=>t.preventDefault());const t={leftCallback:()=>this._slide(this._directionToOrder(ut)),rightCallback:()=>this._slide(this._directionToOrder(ft)),endCallback:()=>{"hover"===this._config.pause&&(this.pause(),this.touchTimeout&&clearTimeout(this.touchTimeout),this.touchTimeout=setTimeout(()=>this._maybeEnableCycle(),500+this._config.interval))}};this._swipeHelper=new ot(this._element,t)}_keydown(t){if(/input|textarea/i.test(t.target.tagName))return;const e=xt[t.key];e&&(t.preventDefault(),this._slide(this._directionToOrder(e)))}_getItemIndex(t){return this._getItems().indexOf(t)}_setActiveIndicatorElement(t){if(!this._indicatorsElement)return;const e=R.findOne(Tt,this._indicatorsElement);e&&(e.classList.remove(Et),e.removeAttribute("aria-current"));const i=R.findOne(`[data-bs-slide-to="${t}"]`,this._indicatorsElement);i&&(i.classList.add(Et),i.setAttribute("aria-current","true"))}_updateInterval(){const t=this._activeElement||this._getActive();if(!t)return;const e=Number.parseInt(t.getAttribute("data-bs-interval"),10);this._config.interval=e||this._config.defaultInterval}_slide(t,e=null){if(this._isSliding)return;const i=this._getActive(),n=t===ht,s=e||v(this._getItems(),i,n,this._config.wrap);if(s===i)return;const o=this._getItemIndex(s),r=e=>P.trigger(this._element,e,{relatedTarget:s,direction:this._orderToDirection(t),from:this._getItemIndex(i),to:o});if(r(pt).defaultPrevented)return;if(!i||!s)return;const a=Boolean(this._interval);this.pause(),this._isSliding=!0,this._setActiveIndicatorElement(o),this._activeElement=s;const l=n?"carousel-item-start":"carousel-item-end",c=n?"carousel-item-next":"carousel-item-prev";s.classList.add(c),u(s),i.classList.add(l),s.classList.add(l),this._queueCallback(()=>{s.classList.remove(l,c),s.classList.add(Et),i.classList.remove(Et,c,l),this._isSliding=!1,r(mt)},i,this._isAnimated()),a&&this.cycle()}_isAnimated(){return this._element.classList.contains("slide")}_getActive(){return R.findOne(Ot,this._element)}_getItems(){return R.find(Ct,this._element)}_clearInterval(){this._interval&&(clearInterval(this._interval),this._interval=null)}_directionToOrder(t){return m()?t===ut?dt:ht:t===ut?ht:dt}_orderToDirection(t){return m()?t===dt?ut:ft:t===dt?ft:ut}static jQueryInterface(t){return this.each(function(){const e=St.getOrCreateInstance(this,t);if("number"!=typeof t){if("string"==typeof t){if(void 0===e[t]||t.startsWith("_")||"constructor"===t)throw new TypeError(`No method named "${t}"`);e[t]()}}else e.to(t)})}}P.on(document,wt,"[data-bs-slide], [data-bs-slide-to]",function(t){const e=R.getElementFromSelector(this);if(!e||!e.classList.contains(At))return;t.preventDefault();const i=St.getOrCreateInstance(e),n=this.getAttribute("data-bs-slide-to");return n?(i.to(n),void i._maybeEnableCycle()):"next"===H.getDataAttribute(this,"slide")?(i.next(),void i._maybeEnableCycle()):(i.prev(),void i._maybeEnableCycle())}),P.on(window,yt,()=>{const t=R.find('[data-bs-ride="carousel"]');for(const e of t)St.getOrCreateInstance(e)}),g(St);const Dt=".bs.collapse",$t=`show${Dt}`,It=`shown${Dt}`,Nt=`hide${Dt}`,Pt=`hidden${Dt}`,Mt=`click${Dt}.data-api`,jt="show",Ft="collapse",Ht="collapsing",Wt=`:scope .${Ft} .${Ft}`,Bt='[data-bs-toggle="collapse"]',zt={parent:null,toggle:!0},Rt={parent:"(null|element)",toggle:"boolean"};class qt extends B{constructor(t,e){super(t,e),this._isTransitioning=!1,this._triggerArray=[];const i=R.find(Bt);for(const t of i){const e=R.getSelectorFromElement(t),i=R.find(e).filter(t=>t===this._element);null!==e&&i.length&&this._triggerArray.push(t)}this._initializeChildren(),this._config.parent||this._addAriaAndCollapsedClass(this._triggerArray,this._isShown()),this._config.toggle&&this.toggle()}static get Default(){return zt}static get DefaultType(){return Rt}static get NAME(){return"collapse"}toggle(){this._isShown()?this.hide():this.show()}show(){if(this._isTransitioning||this._isShown())return;let t=[];if(this._config.parent&&(t=this._getFirstLevelChildren(".collapse.show, .collapse.collapsing").filter(t=>t!==this._element).map(t=>qt.getOrCreateInstance(t,{toggle:!1}))),t.length&&t[0]._isTransitioning)return;if(P.trigger(this._element,$t).defaultPrevented)return;for(const e of t)e.hide();const e=this._getDimension();this._element.classList.remove(Ft),this._element.classList.add(Ht),this._element.style[e]=0,this._addAriaAndCollapsedClass(this._triggerArray,!0),this._isTransitioning=!0;const i=`scroll${e[0].toUpperCase()+e.slice(1)}`;this._queueCallback(()=>{this._isTransitioning=!1,this._element.classList.remove(Ht),this._element.classList.add(Ft,jt),this._element.style[e]="",P.trigger(this._element,It)},this._element,!0),this._element.style[e]=`${this._element[i]}px`}hide(){if(this._isTransitioning||!this._isShown())return;if(P.trigger(this._element,Nt).defaultPrevented)return;const t=this._getDimension();this._element.style[t]=`${this._element.getBoundingClientRect()[t]}px`,u(this._element),this._element.classList.add(Ht),this._element.classList.remove(Ft,jt);for(const t of this._triggerArray){const e=R.getElementFromSelector(t);e&&!this._isShown(e)&&this._addAriaAndCollapsedClass([t],!1)}this._isTransitioning=!0,this._element.style[t]="",this._queueCallback(()=>{this._isTransitioning=!1,this._element.classList.remove(Ht),this._element.classList.add(Ft),P.trigger(this._element,Pt)},this._element,!0)}_isShown(t=this._element){return t.classList.contains(jt)}_configAfterMerge(t){return t.toggle=Boolean(t.toggle),t.parent=a(t.parent),t}_getDimension(){return this._element.classList.contains("collapse-horizontal")?"width":"height"}_initializeChildren(){if(!this._config.parent)return;const t=this._getFirstLevelChildren(Bt);for(const e of t){const t=R.getElementFromSelector(e);t&&this._addAriaAndCollapsedClass([e],this._isShown(t))}}_getFirstLevelChildren(t){const e=R.find(Wt,this._config.parent);return R.find(t,this._config.parent).filter(t=>!e.includes(t))}_addAriaAndCollapsedClass(t,e){if(t.length)for(const i of t)i.classList.toggle("collapsed",!e),i.setAttribute("aria-expanded",e)}static jQueryInterface(t){const e={};return"string"==typeof t&&/show|hide/.test(t)&&(e.toggle=!1),this.each(function(){const i=qt.getOrCreateInstance(this,e);if("string"==typeof t){if(void 0===i[t])throw new TypeError(`No method named "${t}"`);i[t]()}})}}P.on(document,Mt,Bt,function(t){("A"===t.target.tagName||t.delegateTarget&&"A"===t.delegateTarget.tagName)&&t.preventDefault();for(const t of R.getMultipleElementsFromSelector(this))qt.getOrCreateInstance(t,{toggle:!1}).toggle()}),g(qt);var Vt="top",Kt="bottom",Xt="right",Qt="left",Yt="auto",Ut=[Vt,Kt,Xt,Qt],Gt="start",Jt="end",Zt="clippingParents",te="viewport",ee="popper",ie="reference",ne=Ut.reduce(function(t,e){return t.concat([e+"-"+Gt,e+"-"+Jt])},[]),se=[].concat(Ut,[Yt]).reduce(function(t,e){return t.concat([e,e+"-"+Gt,e+"-"+Jt])},[]),oe="beforeRead",re="read",ae="afterRead",le="beforeMain",ce="main",he="afterMain",de="beforeWrite",ue="write",fe="afterWrite",pe=[oe,re,ae,le,ce,he,de,ue,fe];function me(t){return t?(t.nodeName||"").toLowerCase():null}function ge(t){if(null==t)return window;if("[object Window]"!==t.toString()){var e=t.ownerDocument;return e&&e.defaultView||window}return t}function _e(t){return t instanceof ge(t).Element||t instanceof Element}function be(t){return t instanceof ge(t).HTMLElement||t instanceof HTMLElement}function ve(t){return"undefined"!=typeof ShadowRoot&&(t instanceof ge(t).ShadowRoot||t instanceof ShadowRoot)}const ye={name:"applyStyles",enabled:!0,phase:"write",fn:function(t){var e=t.state;Object.keys(e.elements).forEach(function(t){var i=e.styles[t]||{},n=e.attributes[t]||{},s=e.elements[t];be(s)&&me(s)&&(Object.assign(s.style,i),Object.keys(n).forEach(function(t){var e=n[t];!1===e?s.removeAttribute(t):s.setAttribute(t,!0===e?"":e)}))})},effect:function(t){var e=t.state,i={popper:{position:e.options.strategy,left:"0",top:"0",margin:"0"},arrow:{position:"absolute"},reference:{}};return Object.assign(e.elements.popper.style,i.popper),e.styles=i,e.elements.arrow&&Object.assign(e.elements.arrow.style,i.arrow),function(){Object.keys(e.elements).forEach(function(t){var n=e.elements[t],s=e.attributes[t]||{},o=Object.keys(e.styles.hasOwnProperty(t)?e.styles[t]:i[t]).reduce(function(t,e){return t[e]="",t},{});be(n)&&me(n)&&(Object.assign(n.style,o),Object.keys(s).forEach(function(t){n.removeAttribute(t)}))})}},requires:["computeStyles"]};function we(t){return t.split("-")[0]}var Ae=Math.max,Ee=Math.min,Te=Math.round;function Ce(){var t=navigator.userAgentData;return null!=t&&t.brands&&Array.isArray(t.brands)?t.brands.map(function(t){return t.brand+"/"+t.version}).join(" "):navigator.userAgent}function Oe(){return!/^((?!chrome|android).)*safari/i.test(Ce())}function xe(t,e,i){void 0===e&&(e=!1),void 0===i&&(i=!1);var n=t.getBoundingClientRect(),s=1,o=1;e&&be(t)&&(s=t.offsetWidth>0&&Te(n.width)/t.offsetWidth||1,o=t.offsetHeight>0&&Te(n.height)/t.offsetHeight||1);var r=(_e(t)?ge(t):window).visualViewport,a=!Oe()&&i,l=(n.left+(a&&r?r.offsetLeft:0))/s,c=(n.top+(a&&r?r.offsetTop:0))/o,h=n.width/s,d=n.height/o;return{width:h,height:d,top:c,right:l+h,bottom:c+d,left:l,x:l,y:c}}function ke(t){var e=xe(t),i=t.offsetWidth,n=t.offsetHeight;return Math.abs(e.width-i)<=1&&(i=e.width),Math.abs(e.height-n)<=1&&(n=e.height),{x:t.offsetLeft,y:t.offsetTop,width:i,height:n}}function Le(t,e){var i=e.getRootNode&&e.getRootNode();if(t.contains(e))return!0;if(i&&ve(i)){var n=e;do{if(n&&t.isSameNode(n))return!0;n=n.parentNode||n.host}while(n)}return!1}function Se(t){return ge(t).getComputedStyle(t)}function De(t){return["table","td","th"].indexOf(me(t))>=0}function $e(t){return((_e(t)?t.ownerDocument:t.document)||window.document).documentElement}function Ie(t){return"html"===me(t)?t:t.assignedSlot||t.parentNode||(ve(t)?t.host:null)||$e(t)}function Ne(t){return be(t)&&"fixed"!==Se(t).position?t.offsetParent:null}function Pe(t){for(var e=ge(t),i=Ne(t);i&&De(i)&&"static"===Se(i).position;)i=Ne(i);return i&&("html"===me(i)||"body"===me(i)&&"static"===Se(i).position)?e:i||function(t){var e=/firefox/i.test(Ce());if(/Trident/i.test(Ce())&&be(t)&&"fixed"===Se(t).position)return null;var i=Ie(t);for(ve(i)&&(i=i.host);be(i)&&["html","body"].indexOf(me(i))<0;){var n=Se(i);if("none"!==n.transform||"none"!==n.perspective||"paint"===n.contain||-1!==["transform","perspective"].indexOf(n.willChange)||e&&"filter"===n.willChange||e&&n.filter&&"none"!==n.filter)return i;i=i.parentNode}return null}(t)||e}function Me(t){return["top","bottom"].indexOf(t)>=0?"x":"y"}function je(t,e,i){return Ae(t,Ee(e,i))}function Fe(t){return Object.assign({},{top:0,right:0,bottom:0,left:0},t)}function He(t,e){return e.reduce(function(e,i){return e[i]=t,e},{})}const We={name:"arrow",enabled:!0,phase:"main",fn:function(t){var e,i=t.state,n=t.name,s=t.options,o=i.elements.arrow,r=i.modifiersData.popperOffsets,a=we(i.placement),l=Me(a),c=[Qt,Xt].indexOf(a)>=0?"height":"width";if(o&&r){var h=function(t,e){return Fe("number"!=typeof(t="function"==typeof t?t(Object.assign({},e.rects,{placement:e.placement})):t)?t:He(t,Ut))}(s.padding,i),d=ke(o),u="y"===l?Vt:Qt,f="y"===l?Kt:Xt,p=i.rects.reference[c]+i.rects.reference[l]-r[l]-i.rects.popper[c],m=r[l]-i.rects.reference[l],g=Pe(o),_=g?"y"===l?g.clientHeight||0:g.clientWidth||0:0,b=p/2-m/2,v=h[u],y=_-d[c]-h[f],w=_/2-d[c]/2+b,A=je(v,w,y),E=l;i.modifiersData[n]=((e={})[E]=A,e.centerOffset=A-w,e)}},effect:function(t){var e=t.state,i=t.options.element,n=void 0===i?"[data-popper-arrow]":i;null!=n&&("string"!=typeof n||(n=e.elements.popper.querySelector(n)))&&Le(e.elements.popper,n)&&(e.elements.arrow=n)},requires:["popperOffsets"],requiresIfExists:["preventOverflow"]};function Be(t){return t.split("-")[1]}var ze={top:"auto",right:"auto",bottom:"auto",left:"auto"};function Re(t){var e,i=t.popper,n=t.popperRect,s=t.placement,o=t.variation,r=t.offsets,a=t.position,l=t.gpuAcceleration,c=t.adaptive,h=t.roundOffsets,d=t.isFixed,u=r.x,f=void 0===u?0:u,p=r.y,m=void 0===p?0:p,g="function"==typeof h?h({x:f,y:m}):{x:f,y:m};f=g.x,m=g.y;var _=r.hasOwnProperty("x"),b=r.hasOwnProperty("y"),v=Qt,y=Vt,w=window;if(c){var A=Pe(i),E="clientHeight",T="clientWidth";A===ge(i)&&"static"!==Se(A=$e(i)).position&&"absolute"===a&&(E="scrollHeight",T="scrollWidth"),(s===Vt||(s===Qt||s===Xt)&&o===Jt)&&(y=Kt,m-=(d&&A===w&&w.visualViewport?w.visualViewport.height:A[E])-n.height,m*=l?1:-1),s!==Qt&&(s!==Vt&&s!==Kt||o!==Jt)||(v=Xt,f-=(d&&A===w&&w.visualViewport?w.visualViewport.width:A[T])-n.width,f*=l?1:-1)}var C,O=Object.assign({position:a},c&&ze),x=!0===h?function(t,e){var i=t.x,n=t.y,s=e.devicePixelRatio||1;return{x:Te(i*s)/s||0,y:Te(n*s)/s||0}}({x:f,y:m},ge(i)):{x:f,y:m};return f=x.x,m=x.y,l?Object.assign({},O,((C={})[y]=b?"0":"",C[v]=_?"0":"",C.transform=(w.devicePixelRatio||1)<=1?"translate("+f+"px, "+m+"px)":"translate3d("+f+"px, "+m+"px, 0)",C)):Object.assign({},O,((e={})[y]=b?m+"px":"",e[v]=_?f+"px":"",e.transform="",e))}const qe={name:"computeStyles",enabled:!0,phase:"beforeWrite",fn:function(t){var e=t.state,i=t.options,n=i.gpuAcceleration,s=void 0===n||n,o=i.adaptive,r=void 0===o||o,a=i.roundOffsets,l=void 0===a||a,c={placement:we(e.placement),variation:Be(e.placement),popper:e.elements.popper,popperRect:e.rects.popper,gpuAcceleration:s,isFixed:"fixed"===e.options.strategy};null!=e.modifiersData.popperOffsets&&(e.styles.popper=Object.assign({},e.styles.popper,Re(Object.assign({},c,{offsets:e.modifiersData.popperOffsets,position:e.options.strategy,adaptive:r,roundOffsets:l})))),null!=e.modifiersData.arrow&&(e.styles.arrow=Object.assign({},e.styles.arrow,Re(Object.assign({},c,{offsets:e.modifiersData.arrow,position:"absolute",adaptive:!1,roundOffsets:l})))),e.attributes.popper=Object.assign({},e.attributes.popper,{"data-popper-placement":e.placement})},data:{}};var Ve={passive:!0};const Ke={name:"eventListeners",enabled:!0,phase:"write",fn:function(){},effect:function(t){var e=t.state,i=t.instance,n=t.options,s=n.scroll,o=void 0===s||s,r=n.resize,a=void 0===r||r,l=ge(e.elements.popper),c=[].concat(e.scrollParents.reference,e.scrollParents.popper);return o&&c.forEach(function(t){t.addEventListener("scroll",i.update,Ve)}),a&&l.addEventListener("resize",i.update,Ve),function(){o&&c.forEach(function(t){t.removeEventListener("scroll",i.update,Ve)}),a&&l.removeEventListener("resize",i.update,Ve)}},data:{}};var Xe={left:"right",right:"left",bottom:"top",top:"bottom"};function Qe(t){return t.replace(/left|right|bottom|top/g,function(t){return Xe[t]})}var Ye={start:"end",end:"start"};function Ue(t){return t.replace(/start|end/g,function(t){return Ye[t]})}function Ge(t){var e=ge(t);return{scrollLeft:e.pageXOffset,scrollTop:e.pageYOffset}}function Je(t){return xe($e(t)).left+Ge(t).scrollLeft}function Ze(t){var e=Se(t),i=e.overflow,n=e.overflowX,s=e.overflowY;return/auto|scroll|overlay|hidden/.test(i+s+n)}function ti(t){return["html","body","#document"].indexOf(me(t))>=0?t.ownerDocument.body:be(t)&&Ze(t)?t:ti(Ie(t))}function ei(t,e){var i;void 0===e&&(e=[]);var n=ti(t),s=n===(null==(i=t.ownerDocument)?void 0:i.body),o=ge(n),r=s?[o].concat(o.visualViewport||[],Ze(n)?n:[]):n,a=e.concat(r);return s?a:a.concat(ei(Ie(r)))}function ii(t){return Object.assign({},t,{left:t.x,top:t.y,right:t.x+t.width,bottom:t.y+t.height})}function ni(t,e,i){return e===te?ii(function(t,e){var i=ge(t),n=$e(t),s=i.visualViewport,o=n.clientWidth,r=n.clientHeight,a=0,l=0;if(s){o=s.width,r=s.height;var c=Oe();(c||!c&&"fixed"===e)&&(a=s.offsetLeft,l=s.offsetTop)}return{width:o,height:r,x:a+Je(t),y:l}}(t,i)):_e(e)?function(t,e){var i=xe(t,!1,"fixed"===e);return i.top=i.top+t.clientTop,i.left=i.left+t.clientLeft,i.bottom=i.top+t.clientHeight,i.right=i.left+t.clientWidth,i.width=t.clientWidth,i.height=t.clientHeight,i.x=i.left,i.y=i.top,i}(e,i):ii(function(t){var e,i=$e(t),n=Ge(t),s=null==(e=t.ownerDocument)?void 0:e.body,o=Ae(i.scrollWidth,i.clientWidth,s?s.scrollWidth:0,s?s.clientWidth:0),r=Ae(i.scrollHeight,i.clientHeight,s?s.scrollHeight:0,s?s.clientHeight:0),a=-n.scrollLeft+Je(t),l=-n.scrollTop;return"rtl"===Se(s||i).direction&&(a+=Ae(i.clientWidth,s?s.clientWidth:0)-o),{width:o,height:r,x:a,y:l}}($e(t)))}function si(t){var e,i=t.reference,n=t.element,s=t.placement,o=s?we(s):null,r=s?Be(s):null,a=i.x+i.width/2-n.width/2,l=i.y+i.height/2-n.height/2;switch(o){case Vt:e={x:a,y:i.y-n.height};break;case Kt:e={x:a,y:i.y+i.height};break;case Xt:e={x:i.x+i.width,y:l};break;case Qt:e={x:i.x-n.width,y:l};break;default:e={x:i.x,y:i.y}}var c=o?Me(o):null;if(null!=c){var h="y"===c?"height":"width";switch(r){case Gt:e[c]=e[c]-(i[h]/2-n[h]/2);break;case Jt:e[c]=e[c]+(i[h]/2-n[h]/2)}}return e}function oi(t,e){void 0===e&&(e={});var i=e,n=i.placement,s=void 0===n?t.placement:n,o=i.strategy,r=void 0===o?t.strategy:o,a=i.boundary,l=void 0===a?Zt:a,c=i.rootBoundary,h=void 0===c?te:c,d=i.elementContext,u=void 0===d?ee:d,f=i.altBoundary,p=void 0!==f&&f,m=i.padding,g=void 0===m?0:m,_=Fe("number"!=typeof g?g:He(g,Ut)),b=u===ee?ie:ee,v=t.rects.popper,y=t.elements[p?b:u],w=function(t,e,i,n){var s="clippingParents"===e?function(t){var e=ei(Ie(t)),i=["absolute","fixed"].indexOf(Se(t).position)>=0&&be(t)?Pe(t):t;return _e(i)?e.filter(function(t){return _e(t)&&Le(t,i)&&"body"!==me(t)}):[]}(t):[].concat(e),o=[].concat(s,[i]),r=o[0],a=o.reduce(function(e,i){var s=ni(t,i,n);return e.top=Ae(s.top,e.top),e.right=Ee(s.right,e.right),e.bottom=Ee(s.bottom,e.bottom),e.left=Ae(s.left,e.left),e},ni(t,r,n));return a.width=a.right-a.left,a.height=a.bottom-a.top,a.x=a.left,a.y=a.top,a}(_e(y)?y:y.contextElement||$e(t.elements.popper),l,h,r),A=xe(t.elements.reference),E=si({reference:A,element:v,placement:s}),T=ii(Object.assign({},v,E)),C=u===ee?T:A,O={top:w.top-C.top+_.top,bottom:C.bottom-w.bottom+_.bottom,left:w.left-C.left+_.left,right:C.right-w.right+_.right},x=t.modifiersData.offset;if(u===ee&&x){var k=x[s];Object.keys(O).forEach(function(t){var e=[Xt,Kt].indexOf(t)>=0?1:-1,i=[Vt,Kt].indexOf(t)>=0?"y":"x";O[t]+=k[i]*e})}return O}function ri(t,e){void 0===e&&(e={});var i=e,n=i.placement,s=i.boundary,o=i.rootBoundary,r=i.padding,a=i.flipVariations,l=i.allowedAutoPlacements,c=void 0===l?se:l,h=Be(n),d=h?a?ne:ne.filter(function(t){return Be(t)===h}):Ut,u=d.filter(function(t){return c.indexOf(t)>=0});0===u.length&&(u=d);var f=u.reduce(function(e,i){return e[i]=oi(t,{placement:i,boundary:s,rootBoundary:o,padding:r})[we(i)],e},{});return Object.keys(f).sort(function(t,e){return f[t]-f[e]})}const ai={name:"flip",enabled:!0,phase:"main",fn:function(t){var e=t.state,i=t.options,n=t.name;if(!e.modifiersData[n]._skip){for(var s=i.mainAxis,o=void 0===s||s,r=i.altAxis,a=void 0===r||r,l=i.fallbackPlacements,c=i.padding,h=i.boundary,d=i.rootBoundary,u=i.altBoundary,f=i.flipVariations,p=void 0===f||f,m=i.allowedAutoPlacements,g=e.options.placement,_=we(g),b=l||(_!==g&&p?function(t){if(we(t)===Yt)return[];var e=Qe(t);return[Ue(t),e,Ue(e)]}(g):[Qe(g)]),v=[g].concat(b).reduce(function(t,i){return t.concat(we(i)===Yt?ri(e,{placement:i,boundary:h,rootBoundary:d,padding:c,flipVariations:p,allowedAutoPlacements:m}):i)},[]),y=e.rects.reference,w=e.rects.popper,A=new Map,E=!0,T=v[0],C=0;C<v.length;C++){var O=v[C],x=we(O),k=Be(O)===Gt,L=[Vt,Kt].indexOf(x)>=0,S=L?"width":"height",D=oi(e,{placement:O,boundary:h,rootBoundary:d,altBoundary:u,padding:c}),$=L?k?Xt:Qt:k?Kt:Vt;y[S]>w[S]&&($=Qe($));var I=Qe($),N=[];if(o&&N.push(D[x]<=0),a&&N.push(D[$]<=0,D[I]<=0),N.every(function(t){return t})){T=O,E=!1;break}A.set(O,N)}if(E)for(var P=function(t){var e=v.find(function(e){var i=A.get(e);if(i)return i.slice(0,t).every(function(t){return t})});if(e)return T=e,"break"},M=p?3:1;M>0&&"break"!==P(M);M--);e.placement!==T&&(e.modifiersData[n]._skip=!0,e.placement=T,e.reset=!0)}},requiresIfExists:["offset"],data:{_skip:!1}};function li(t,e,i){return void 0===i&&(i={x:0,y:0}),{top:t.top-e.height-i.y,right:t.right-e.width+i.x,bottom:t.bottom-e.height+i.y,left:t.left-e.width-i.x}}function ci(t){return[Vt,Xt,Kt,Qt].some(function(e){return t[e]>=0})}const hi={name:"hide",enabled:!0,phase:"main",requiresIfExists:["preventOverflow"],fn:function(t){var e=t.state,i=t.name,n=e.rects.reference,s=e.rects.popper,o=e.modifiersData.preventOverflow,r=oi(e,{elementContext:"reference"}),a=oi(e,{altBoundary:!0}),l=li(r,n),c=li(a,s,o),h=ci(l),d=ci(c);e.modifiersData[i]={referenceClippingOffsets:l,popperEscapeOffsets:c,isReferenceHidden:h,hasPopperEscaped:d},e.attributes.popper=Object.assign({},e.attributes.popper,{"data-popper-reference-hidden":h,"data-popper-escaped":d})}},di={name:"offset",enabled:!0,phase:"main",requires:["popperOffsets"],fn:function(t){var e=t.state,i=t.options,n=t.name,s=i.offset,o=void 0===s?[0,0]:s,r=se.reduce(function(t,i){return t[i]=function(t,e,i){var n=we(t),s=[Qt,Vt].indexOf(n)>=0?-1:1,o="function"==typeof i?i(Object.assign({},e,{placement:t})):i,r=o[0],a=o[1];return r=r||0,a=(a||0)*s,[Qt,Xt].indexOf(n)>=0?{x:a,y:r}:{x:r,y:a}}(i,e.rects,o),t},{}),a=r[e.placement],l=a.x,c=a.y;null!=e.modifiersData.popperOffsets&&(e.modifiersData.popperOffsets.x+=l,e.modifiersData.popperOffsets.y+=c),e.modifiersData[n]=r}},ui={name:"popperOffsets",enabled:!0,phase:"read",fn:function(t){var e=t.state,i=t.name;e.modifiersData[i]=si({reference:e.rects.reference,element:e.rects.popper,placement:e.placement})},data:{}},fi={name:"preventOverflow",enabled:!0,phase:"main",fn:function(t){var e=t.state,i=t.options,n=t.name,s=i.mainAxis,o=void 0===s||s,r=i.altAxis,a=void 0!==r&&r,l=i.boundary,c=i.rootBoundary,h=i.altBoundary,d=i.padding,u=i.tether,f=void 0===u||u,p=i.tetherOffset,m=void 0===p?0:p,g=oi(e,{boundary:l,rootBoundary:c,padding:d,altBoundary:h}),_=we(e.placement),b=Be(e.placement),v=!b,y=Me(_),w="x"===y?"y":"x",A=e.modifiersData.popperOffsets,E=e.rects.reference,T=e.rects.popper,C="function"==typeof m?m(Object.assign({},e.rects,{placement:e.placement})):m,O="number"==typeof C?{mainAxis:C,altAxis:C}:Object.assign({mainAxis:0,altAxis:0},C),x=e.modifiersData.offset?e.modifiersData.offset[e.placement]:null,k={x:0,y:0};if(A){if(o){var L,S="y"===y?Vt:Qt,D="y"===y?Kt:Xt,$="y"===y?"height":"width",I=A[y],N=I+g[S],P=I-g[D],M=f?-T[$]/2:0,j=b===Gt?E[$]:T[$],F=b===Gt?-T[$]:-E[$],H=e.elements.arrow,W=f&&H?ke(H):{width:0,height:0},B=e.modifiersData["arrow#persistent"]?e.modifiersData["arrow#persistent"].padding:{top:0,right:0,bottom:0,left:0},z=B[S],R=B[D],q=je(0,E[$],W[$]),V=v?E[$]/2-M-q-z-O.mainAxis:j-q-z-O.mainAxis,K=v?-E[$]/2+M+q+R+O.mainAxis:F+q+R+O.mainAxis,X=e.elements.arrow&&Pe(e.elements.arrow),Q=X?"y"===y?X.clientTop||0:X.clientLeft||0:0,Y=null!=(L=null==x?void 0:x[y])?L:0,U=I+K-Y,G=je(f?Ee(N,I+V-Y-Q):N,I,f?Ae(P,U):P);A[y]=G,k[y]=G-I}if(a){var J,Z="x"===y?Vt:Qt,tt="x"===y?Kt:Xt,et=A[w],it="y"===w?"height":"width",nt=et+g[Z],st=et-g[tt],ot=-1!==[Vt,Qt].indexOf(_),rt=null!=(J=null==x?void 0:x[w])?J:0,at=ot?nt:et-E[it]-T[it]-rt+O.altAxis,lt=ot?et+E[it]+T[it]-rt-O.altAxis:st,ct=f&&ot?function(t,e,i){var n=je(t,e,i);return n>i?i:n}(at,et,lt):je(f?at:nt,et,f?lt:st);A[w]=ct,k[w]=ct-et}e.modifiersData[n]=k}},requiresIfExists:["offset"]};function pi(t,e,i){void 0===i&&(i=!1);var n,s,o=be(e),r=be(e)&&function(t){var e=t.getBoundingClientRect(),i=Te(e.width)/t.offsetWidth||1,n=Te(e.height)/t.offsetHeight||1;return 1!==i||1!==n}(e),a=$e(e),l=xe(t,r,i),c={scrollLeft:0,scrollTop:0},h={x:0,y:0};return(o||!o&&!i)&&(("body"!==me(e)||Ze(a))&&(c=(n=e)!==ge(n)&&be(n)?{scrollLeft:(s=n).scrollLeft,scrollTop:s.scrollTop}:Ge(n)),be(e)?((h=xe(e,!0)).x+=e.clientLeft,h.y+=e.clientTop):a&&(h.x=Je(a))),{x:l.left+c.scrollLeft-h.x,y:l.top+c.scrollTop-h.y,width:l.width,height:l.height}}function mi(t){var e=new Map,i=new Set,n=[];function s(t){i.add(t.name),[].concat(t.requires||[],t.requiresIfExists||[]).forEach(function(t){if(!i.has(t)){var n=e.get(t);n&&s(n)}}),n.push(t)}return t.forEach(function(t){e.set(t.name,t)}),t.forEach(function(t){i.has(t.name)||s(t)}),n}var gi={placement:"bottom",modifiers:[],strategy:"absolute"};function _i(){for(var t=arguments.length,e=new Array(t),i=0;i<t;i++)e[i]=arguments[i];return!e.some(function(t){return!(t&&"function"==typeof t.getBoundingClientRect)})}function bi(t){void 0===t&&(t={});var e=t,i=e.defaultModifiers,n=void 0===i?[]:i,s=e.defaultOptions,o=void 0===s?gi:s;return function(t,e,i){void 0===i&&(i=o);var s,r,a={placement:"bottom",orderedModifiers:[],options:Object.assign({},gi,o),modifiersData:{},elements:{reference:t,popper:e},attributes:{},styles:{}},l=[],c=!1,h={state:a,setOptions:function(i){var s="function"==typeof i?i(a.options):i;d(),a.options=Object.assign({},o,a.options,s),a.scrollParents={reference:_e(t)?ei(t):t.contextElement?ei(t.contextElement):[],popper:ei(e)};var r,c,u=function(t){var e=mi(t);return pe.reduce(function(t,i){return t.concat(e.filter(function(t){return t.phase===i}))},[])}((r=[].concat(n,a.options.modifiers),c=r.reduce(function(t,e){var i=t[e.name];return t[e.name]=i?Object.assign({},i,e,{options:Object.assign({},i.options,e.options),data:Object.assign({},i.data,e.data)}):e,t},{}),Object.keys(c).map(function(t){return c[t]})));return a.orderedModifiers=u.filter(function(t){return t.enabled}),a.orderedModifiers.forEach(function(t){var e=t.name,i=t.options,n=void 0===i?{}:i,s=t.effect;if("function"==typeof s){var o=s({state:a,name:e,instance:h,options:n});l.push(o||function(){})}}),h.update()},forceUpdate:function(){if(!c){var t=a.elements,e=t.reference,i=t.popper;if(_i(e,i)){a.rects={reference:pi(e,Pe(i),"fixed"===a.options.strategy),popper:ke(i)},a.reset=!1,a.placement=a.options.placement,a.orderedModifiers.forEach(function(t){return a.modifiersData[t.name]=Object.assign({},t.data)});for(var n=0;n<a.orderedModifiers.length;n++)if(!0!==a.reset){var s=a.orderedModifiers[n],o=s.fn,r=s.options,l=void 0===r?{}:r,d=s.name;"function"==typeof o&&(a=o({state:a,options:l,name:d,instance:h})||a)}else a.reset=!1,n=-1}}},update:(s=function(){return new Promise(function(t){h.forceUpdate(),t(a)})},function(){return r||(r=new Promise(function(t){Promise.resolve().then(function(){r=void 0,t(s())})})),r}),destroy:function(){d(),c=!0}};if(!_i(t,e))return h;function d(){l.forEach(function(t){return t()}),l=[]}return h.setOptions(i).then(function(t){!c&&i.onFirstUpdate&&i.onFirstUpdate(t)}),h}}var vi=bi({defaultModifiers:[Ke,ui,qe,ye,di,ai,fi,We,hi]});const yi=Object.freeze(Object.defineProperty({__proto__:null,afterMain:he,afterRead:ae,afterWrite:fe,applyStyles:ye,arrow:We,auto:Yt,basePlacements:Ut,beforeMain:le,beforeRead:oe,beforeWrite:de,bottom:Kt,clippingParents:Zt,computeStyles:qe,createPopper:vi,detectOverflow:oi,end:Jt,eventListeners:Ke,flip:ai,hide:hi,left:Qt,main:ce,modifierPhases:pe,offset:di,placements:se,popper:ee,popperGenerator:bi,popperOffsets:ui,preventOverflow:fi,read:re,reference:ie,right:Xt,start:Gt,top:Vt,variationPlacements:ne,viewport:te,write:ue},Symbol.toStringTag,{value:"Module"})),wi="dropdown",Ai=".bs.dropdown",Ei=".data-api",Ti="ArrowUp",Ci="ArrowDown",Oi=`hide${Ai}`,xi=`hidden${Ai}`,ki=`show${Ai}`,Li=`shown${Ai}`,Si=`click${Ai}${Ei}`,Di=`keydown${Ai}${Ei}`,$i=`keyup${Ai}${Ei}`,Ii="show",Ni='[data-bs-toggle="dropdown"]:not(.disabled):not(:disabled)',Pi=`${Ni}.${Ii}`,Mi=".dropdown-menu",ji=m()?"top-end":"top-start",Fi=m()?"top-start":"top-end",Hi=m()?"bottom-end":"bottom-start",Wi=m()?"bottom-start":"bottom-end",Bi=m()?"left-start":"right-start",zi=m()?"right-start":"left-start",Ri={autoClose:!0,boundary:"clippingParents",display:"dynamic",offset:[0,2],popperConfig:null,reference:"toggle"},qi={autoClose:"(boolean|string)",boundary:"(string|element)",display:"string",offset:"(array|string|function)",popperConfig:"(null|object|function)",reference:"(string|element|object)"};class Vi extends B{constructor(t,e){super(t,e),this._popper=null,this._parent=this._element.parentNode,this._menu=R.next(this._element,Mi)[0]||R.prev(this._element,Mi)[0]||R.findOne(Mi,this._parent),this._inNavbar=this._detectNavbar()}static get Default(){return Ri}static get DefaultType(){return qi}static get NAME(){return wi}toggle(){return this._isShown()?this.hide():this.show()}show(){if(c(this._element)||this._isShown())return;const t={relatedTarget:this._element};if(!P.trigger(this._element,ki,t).defaultPrevented){if(this._createPopper(),"ontouchstart"in document.documentElement&&!this._parent.closest(".navbar-nav"))for(const t of[].concat(...document.body.children))P.on(t,"mouseover",d);this._element.focus(),this._element.setAttribute("aria-expanded",!0),this._menu.classList.add(Ii),this._element.classList.add(Ii),P.trigger(this._element,Li,t)}}hide(){if(c(this._element)||!this._isShown())return;const t={relatedTarget:this._element};this._completeHide(t)}dispose(){this._popper&&this._popper.destroy(),super.dispose()}update(){this._inNavbar=this._detectNavbar(),this._popper&&this._popper.update()}_completeHide(t){if(!P.trigger(this._element,Oi,t).defaultPrevented){if("ontouchstart"in document.documentElement)for(const t of[].concat(...document.body.children))P.off(t,"mouseover",d);this._popper&&this._popper.destroy(),this._menu.classList.remove(Ii),this._element.classList.remove(Ii),this._element.setAttribute("aria-expanded","false"),H.removeDataAttribute(this._menu,"popper"),P.trigger(this._element,xi,t)}}_getConfig(t){if("object"==typeof(t=super._getConfig(t)).reference&&!r(t.reference)&&"function"!=typeof t.reference.getBoundingClientRect)throw new TypeError(`${wi.toUpperCase()}: Option "reference" provided type "object" without a required "getBoundingClientRect" method.`);return t}_createPopper(){if(void 0===yi)throw new TypeError("Bootstrap's dropdowns require Popper (https://github.com/floating-ui/popper-docs/blob/main/docs/v2/index.md)");let t=this._element;"parent"===this._config.reference?t=this._parent:r(this._config.reference)?t=a(this._config.reference):"object"==typeof this._config.reference&&(t=this._config.reference);const e=this._getPopperConfig();this._popper=vi(t,this._menu,e)}_isShown(){return this._menu.classList.contains(Ii)}_getPlacement(){const t=this._parent;if(t.classList.contains("dropend"))return Bi;if(t.classList.contains("dropstart"))return zi;if(t.classList.contains("dropup-center"))return"top";if(t.classList.contains("dropdown-center"))return"bottom";const e="end"===getComputedStyle(this._menu).getPropertyValue("--bs-position").trim();return t.classList.contains("dropup")?e?Fi:ji:e?Wi:Hi}_detectNavbar(){return null!==this._element.closest(".navbar")}_getOffset(){const{offset:t}=this._config;return"string"==typeof t?t.split(",").map(t=>Number.parseInt(t,10)):"function"==typeof t?e=>t(e,this._element):t}_getPopperConfig(){const t={placement:this._getPlacement(),modifiers:[{name:"preventOverflow",options:{boundary:this._config.boundary}},{name:"offset",options:{offset:this._getOffset()}}]};return(this._inNavbar||"static"===this._config.display)&&(H.setDataAttribute(this._menu,"popper","static"),t.modifiers=[{name:"applyStyles",enabled:!1}]),{...t,..._(this._config.popperConfig,[void 0,t])}}_selectMenuItem({key:t,target:e}){const i=R.find(".dropdown-menu .dropdown-item:not(.disabled):not(:disabled)",this._menu).filter(t=>l(t));i.length&&v(i,e,t===Ci,!i.includes(e)).focus()}static jQueryInterface(t){return this.each(function(){const e=Vi.getOrCreateInstance(this,t);if("string"==typeof t){if(void 0===e[t])throw new TypeError(`No method named "${t}"`);e[t]()}})}static clearMenus(t){if(2===t.button||"keyup"===t.type&&"Tab"!==t.key)return;const e=R.find(Pi);for(const i of e){const e=Vi.getInstance(i);if(!e||!1===e._config.autoClose)continue;const n=t.composedPath(),s=n.includes(e._menu);if(n.includes(e._element)||"inside"===e._config.autoClose&&!s||"outside"===e._config.autoClose&&s)continue;if(e._menu.contains(t.target)&&("keyup"===t.type&&"Tab"===t.key||/input|select|option|textarea|form/i.test(t.target.tagName)))continue;const o={relatedTarget:e._element};"click"===t.type&&(o.clickEvent=t),e._completeHide(o)}}static dataApiKeydownHandler(t){const e=/input|textarea/i.test(t.target.tagName),i="Escape"===t.key,n=[Ti,Ci].includes(t.key);if(!n&&!i)return;if(e&&!i)return;t.preventDefault();const s=this.matches(Ni)?this:R.prev(this,Ni)[0]||R.next(this,Ni)[0]||R.findOne(Ni,t.delegateTarget.parentNode),o=Vi.getOrCreateInstance(s);if(n)return t.stopPropagation(),o.show(),void o._selectMenuItem(t);o._isShown()&&(t.stopPropagation(),o.hide(),s.focus())}}P.on(document,Di,Ni,Vi.dataApiKeydownHandler),P.on(document,Di,Mi,Vi.dataApiKeydownHandler),P.on(document,Si,Vi.clearMenus),P.on(document,$i,Vi.clearMenus),P.on(document,Si,Ni,function(t){t.preventDefault(),Vi.getOrCreateInstance(this).toggle()}),g(Vi);const Ki="backdrop",Xi="show",Qi=`mousedown.bs.${Ki}`,Yi={className:"modal-backdrop",clickCallback:null,isAnimated:!1,isVisible:!0,rootElement:"body"},Ui={className:"string",clickCallback:"(function|null)",isAnimated:"boolean",isVisible:"boolean",rootElement:"(element|string)"};class Gi extends W{constructor(t){super(),this._config=this._getConfig(t),this._isAppended=!1,this._element=null}static get Default(){return Yi}static get DefaultType(){return Ui}static get NAME(){return Ki}show(t){if(!this._config.isVisible)return void _(t);this._append();const e=this._getElement();this._config.isAnimated&&u(e),e.classList.add(Xi),this._emulateAnimation(()=>{_(t)})}hide(t){this._config.isVisible?(this._getElement().classList.remove(Xi),this._emulateAnimation(()=>{this.dispose(),_(t)})):_(t)}dispose(){this._isAppended&&(P.off(this._element,Qi),this._element.remove(),this._isAppended=!1)}_getElement(){if(!this._element){const t=document.createElement("div");t.className=this._config.className,this._config.isAnimated&&t.classList.add("fade"),this._element=t}return this._element}_configAfterMerge(t){return t.rootElement=a(t.rootElement),t}_append(){if(this._isAppended)return;const t=this._getElement();this._config.rootElement.append(t),P.on(t,Qi,()=>{_(this._config.clickCallback)}),this._isAppended=!0}_emulateAnimation(t){b(t,this._getElement(),this._config.isAnimated)}}const Ji=".bs.focustrap",Zi=`focusin${Ji}`,tn=`keydown.tab${Ji}`,en="backward",nn={autofocus:!0,trapElement:null},sn={autofocus:"boolean",trapElement:"element"};class on extends W{constructor(t){super(),this._config=this._getConfig(t),this._isActive=!1,this._lastTabNavDirection=null}static get Default(){return nn}static get DefaultType(){return sn}static get NAME(){return"focustrap"}activate(){this._isActive||(this._config.autofocus&&this._config.trapElement.focus(),P.off(document,Ji),P.on(document,Zi,t=>this._handleFocusin(t)),P.on(document,tn,t=>this._handleKeydown(t)),this._isActive=!0)}deactivate(){this._isActive&&(this._isActive=!1,P.off(document,Ji))}_handleFocusin(t){const{trapElement:e}=this._config;if(t.target===document||t.target===e||e.contains(t.target))return;const i=R.focusableChildren(e);0===i.length?e.focus():this._lastTabNavDirection===en?i[i.length-1].focus():i[0].focus()}_handleKeydown(t){"Tab"===t.key&&(this._lastTabNavDirection=t.shiftKey?en:"forward")}}const rn=".fixed-top, .fixed-bottom, .is-fixed, .sticky-top",an=".sticky-top",ln="padding-right",cn="margin-right";class hn{constructor(){this._element=document.body}getWidth(){const t=document.documentElement.clientWidth;return Math.abs(window.innerWidth-t)}hide(){const t=this.getWidth();this._disableOverFlow(),this._setElementAttributes(this._element,ln,e=>e+t),this._setElementAttributes(rn,ln,e=>e+t),this._setElementAttributes(an,cn,e=>e-t)}reset(){this._resetElementAttributes(this._element,"overflow"),this._resetElementAttributes(this._element,ln),this._resetElementAttributes(rn,ln),this._resetElementAttributes(an,cn)}isOverflowing(){return this.getWidth()>0}_disableOverFlow(){this._saveInitialAttribute(this._element,"overflow"),this._element.style.overflow="hidden"}_setElementAttributes(t,e,i){const n=this.getWidth();this._applyManipulationCallback(t,t=>{if(t!==this._element&&window.innerWidth>t.clientWidth+n)return;this._saveInitialAttribute(t,e);const s=window.getComputedStyle(t).getPropertyValue(e);t.style.setProperty(e,`${i(Number.parseFloat(s))}px`)})}_saveInitialAttribute(t,e){const i=t.style.getPropertyValue(e);i&&H.setDataAttribute(t,e,i)}_resetElementAttributes(t,e){this._applyManipulationCallback(t,t=>{const i=H.getDataAttribute(t,e);null!==i?(H.removeDataAttribute(t,e),t.style.setProperty(e,i)):t.style.removeProperty(e)})}_applyManipulationCallback(t,e){if(r(t))e(t);else for(const i of R.find(t,this._element))e(i)}}const dn=".bs.modal",un=`hide${dn}`,fn=`hidePrevented${dn}`,pn=`hidden${dn}`,mn=`show${dn}`,gn=`shown${dn}`,_n=`resize${dn}`,bn=`click.dismiss${dn}`,vn=`mousedown.dismiss${dn}`,yn=`keydown.dismiss${dn}`,wn=`click${dn}.data-api`,An="modal-open",En="show",Tn="modal-static",Cn={backdrop:!0,focus:!0,keyboard:!0},On={backdrop:"(boolean|string)",focus:"boolean",keyboard:"boolean"};class xn extends B{constructor(t,e){super(t,e),this._dialog=R.findOne(".modal-dialog",this._element),this._backdrop=this._initializeBackDrop(),this._focustrap=this._initializeFocusTrap(),this._isShown=!1,this._isTransitioning=!1,this._scrollBar=new hn,this._addEventListeners()}static get Default(){return Cn}static get DefaultType(){return On}static get NAME(){return"modal"}toggle(t){return this._isShown?this.hide():this.show(t)}show(t){this._isShown||this._isTransitioning||P.trigger(this._element,mn,{relatedTarget:t}).defaultPrevented||(this._isShown=!0,this._isTransitioning=!0,this._scrollBar.hide(),document.body.classList.add(An),this._adjustDialog(),this._backdrop.show(()=>this._showElement(t)))}hide(){this._isShown&&!this._isTransitioning&&(P.trigger(this._element,un).defaultPrevented||(this._isShown=!1,this._isTransitioning=!0,this._focustrap.deactivate(),this._element.classList.remove(En),this._queueCallback(()=>this._hideModal(),this._element,this._isAnimated())))}dispose(){P.off(window,dn),P.off(this._dialog,dn),this._backdrop.dispose(),this._focustrap.deactivate(),super.dispose()}handleUpdate(){this._adjustDialog()}_initializeBackDrop(){return new Gi({isVisible:Boolean(this._config.backdrop),isAnimated:this._isAnimated()})}_initializeFocusTrap(){return new on({trapElement:this._element})}_showElement(t){document.body.contains(this._element)||document.body.append(this._element),this._element.style.display="block",this._element.removeAttribute("aria-hidden"),this._element.setAttribute("aria-modal",!0),this._element.setAttribute("role","dialog"),this._element.scrollTop=0;const e=R.findOne(".modal-body",this._dialog);e&&(e.scrollTop=0),u(this._element),this._element.classList.add(En),this._queueCallback(()=>{this._config.focus&&this._focustrap.activate(),this._isTransitioning=!1,P.trigger(this._element,gn,{relatedTarget:t})},this._dialog,this._isAnimated())}_addEventListeners(){P.on(this._element,yn,t=>{"Escape"===t.key&&(this._config.keyboard?this.hide():this._triggerBackdropTransition())}),P.on(window,_n,()=>{this._isShown&&!this._isTransitioning&&this._adjustDialog()}),P.on(this._element,vn,t=>{P.one(this._element,bn,e=>{this._element===t.target&&this._element===e.target&&("static"!==this._config.backdrop?this._config.backdrop&&this.hide():this._triggerBackdropTransition())})})}_hideModal(){this._element.style.display="none",this._element.setAttribute("aria-hidden",!0),this._element.removeAttribute("aria-modal"),this._element.removeAttribute("role"),this._isTransitioning=!1,this._backdrop.hide(()=>{document.body.classList.remove(An),this._resetAdjustments(),this._scrollBar.reset(),P.trigger(this._element,pn)})}_isAnimated(){return this._element.classList.contains("fade")}_triggerBackdropTransition(){if(P.trigger(this._element,fn).defaultPrevented)return;const t=this._element.scrollHeight>document.documentElement.clientHeight,e=this._element.style.overflowY;"hidden"===e||this._element.classList.contains(Tn)||(t||(this._element.style.overflowY="hidden"),this._element.classList.add(Tn),this._queueCallback(()=>{this._element.classList.remove(Tn),this._queueCallback(()=>{this._element.style.overflowY=e},this._dialog)},this._dialog),this._element.focus())}_adjustDialog(){const t=this._element.scrollHeight>document.documentElement.clientHeight,e=this._scrollBar.getWidth(),i=e>0;if(i&&!t){const t=m()?"paddingLeft":"paddingRight";this._element.style[t]=`${e}px`}if(!i&&t){const t=m()?"paddingRight":"paddingLeft";this._element.style[t]=`${e}px`}}_resetAdjustments(){this._element.style.paddingLeft="",this._element.style.paddingRight=""}static jQueryInterface(t,e){return this.each(function(){const i=xn.getOrCreateInstance(this,t);if("string"==typeof t){if(void 0===i[t])throw new TypeError(`No method named "${t}"`);i[t](e)}})}}P.on(document,wn,'[data-bs-toggle="modal"]',function(t){const e=R.getElementFromSelector(this);["A","AREA"].includes(this.tagName)&&t.preventDefault(),P.one(e,mn,t=>{t.defaultPrevented||P.one(e,pn,()=>{l(this)&&this.focus()})});const i=R.findOne(".modal.show");i&&xn.getInstance(i).hide(),xn.getOrCreateInstance(e).toggle(this)}),q(xn),g(xn);const kn=".bs.offcanvas",Ln=".data-api",Sn=`load${kn}${Ln}`,Dn="show",$n="showing",In="hiding",Nn=".offcanvas.show",Pn=`show${kn}`,Mn=`shown${kn}`,jn=`hide${kn}`,Fn=`hidePrevented${kn}`,Hn=`hidden${kn}`,Wn=`resize${kn}`,Bn=`click${kn}${Ln}`,zn=`keydown.dismiss${kn}`,Rn={backdrop:!0,keyboard:!0,scroll:!1},qn={backdrop:"(boolean|string)",keyboard:"boolean",scroll:"boolean"};class Vn extends B{constructor(t,e){super(t,e),this._isShown=!1,this._backdrop=this._initializeBackDrop(),this._focustrap=this._initializeFocusTrap(),this._addEventListeners()}static get Default(){return Rn}static get DefaultType(){return qn}static get NAME(){return"offcanvas"}toggle(t){return this._isShown?this.hide():this.show(t)}show(t){this._isShown||P.trigger(this._element,Pn,{relatedTarget:t}).defaultPrevented||(this._isShown=!0,this._backdrop.show(),this._config.scroll||(new hn).hide(),this._element.setAttribute("aria-modal",!0),this._element.setAttribute("role","dialog"),this._element.classList.add($n),this._queueCallback(()=>{this._config.scroll&&!this._config.backdrop||this._focustrap.activate(),this._element.classList.add(Dn),this._element.classList.remove($n),P.trigger(this._element,Mn,{relatedTarget:t})},this._element,!0))}hide(){this._isShown&&(P.trigger(this._element,jn).defaultPrevented||(this._focustrap.deactivate(),this._element.blur(),this._isShown=!1,this._element.classList.add(In),this._backdrop.hide(),this._queueCallback(()=>{this._element.classList.remove(Dn,In),this._element.removeAttribute("aria-modal"),this._element.removeAttribute("role"),this._config.scroll||(new hn).reset(),P.trigger(this._element,Hn)},this._element,!0)))}dispose(){this._backdrop.dispose(),this._focustrap.deactivate(),super.dispose()}_initializeBackDrop(){const t=Boolean(this._config.backdrop);return new Gi({className:"offcanvas-backdrop",isVisible:t,isAnimated:!0,rootElement:this._element.parentNode,clickCallback:t?()=>{"static"!==this._config.backdrop?this.hide():P.trigger(this._element,Fn)}:null})}_initializeFocusTrap(){return new on({trapElement:this._element})}_addEventListeners(){P.on(this._element,zn,t=>{"Escape"===t.key&&(this._config.keyboard?this.hide():P.trigger(this._element,Fn))})}static jQueryInterface(t){return this.each(function(){const e=Vn.getOrCreateInstance(this,t);if("string"==typeof t){if(void 0===e[t]||t.startsWith("_")||"constructor"===t)throw new TypeError(`No method named "${t}"`);e[t](this)}})}}P.on(document,Bn,'[data-bs-toggle="offcanvas"]',function(t){const e=R.getElementFromSelector(this);if(["A","AREA"].includes(this.tagName)&&t.preventDefault(),c(this))return;P.one(e,Hn,()=>{l(this)&&this.focus()});const i=R.findOne(Nn);i&&i!==e&&Vn.getInstance(i).hide(),Vn.getOrCreateInstance(e).toggle(this)}),P.on(window,Sn,()=>{for(const t of R.find(Nn))Vn.getOrCreateInstance(t).show()}),P.on(window,Wn,()=>{for(const t of R.find("[aria-modal][class*=show][class*=offcanvas-]"))"fixed"!==getComputedStyle(t).position&&Vn.getOrCreateInstance(t).hide()}),q(Vn),g(Vn);const Kn={"*":["class","dir","id","lang","role",/^aria-[\w-]*$/i],a:["target","href","title","rel"],area:[],b:[],br:[],col:[],code:[],dd:[],div:[],dl:[],dt:[],em:[],hr:[],h1:[],h2:[],h3:[],h4:[],h5:[],h6:[],i:[],img:["src","srcset","alt","title","width","height"],li:[],ol:[],p:[],pre:[],s:[],small:[],span:[],sub:[],sup:[],strong:[],u:[],ul:[]},Xn=new Set(["background","cite","href","itemtype","longdesc","poster","src","xlink:href"]),Qn=/^(?!javascript:)(?:[a-z0-9+.-]+:|[^&:/?#]*(?:[/?#]|$))/i,Yn=(t,e)=>{const i=t.nodeName.toLowerCase();return e.includes(i)?!Xn.has(i)||Boolean(Qn.test(t.nodeValue)):e.filter(t=>t instanceof RegExp).some(t=>t.test(i))},Un={allowList:Kn,content:{},extraClass:"",html:!1,sanitize:!0,sanitizeFn:null,template:"<div></div>"},Gn={allowList:"object",content:"object",extraClass:"(string|function)",html:"boolean",sanitize:"boolean",sanitizeFn:"(null|function)",template:"string"},Jn={entry:"(string|element|function|null)",selector:"(string|element)"};class Zn extends W{constructor(t){super(),this._config=this._getConfig(t)}static get Default(){return Un}static get DefaultType(){return Gn}static get NAME(){return"TemplateFactory"}getContent(){return Object.values(this._config.content).map(t=>this._resolvePossibleFunction(t)).filter(Boolean)}hasContent(){return this.getContent().length>0}changeContent(t){return this._checkContent(t),this._config.content={...this._config.content,...t},this}toHtml(){const t=document.createElement("div");t.innerHTML=this._maybeSanitize(this._config.template);for(const[e,i]of Object.entries(this._config.content))this._setContent(t,i,e);const e=t.children[0],i=this._resolvePossibleFunction(this._config.extraClass);return i&&e.classList.add(...i.split(" ")),e}_typeCheckConfig(t){super._typeCheckConfig(t),this._checkContent(t.content)}_checkContent(t){for(const[e,i]of Object.entries(t))super._typeCheckConfig({selector:e,entry:i},Jn)}_setContent(t,e,i){const n=R.findOne(i,t);n&&((e=this._resolvePossibleFunction(e))?r(e)?this._putElementInTemplate(a(e),n):this._config.html?n.innerHTML=this._maybeSanitize(e):n.textContent=e:n.remove())}_maybeSanitize(t){return this._config.sanitize?function(t,e,i){if(!t.length)return t;if(i&&"function"==typeof i)return i(t);const n=(new window.DOMParser).parseFromString(t,"text/html"),s=[].concat(...n.body.querySelectorAll("*"));for(const t of s){const i=t.nodeName.toLowerCase();if(!Object.keys(e).includes(i)){t.remove();continue}const n=[].concat(...t.attributes),s=[].concat(e["*"]||[],e[i]||[]);for(const e of n)Yn(e,s)||t.removeAttribute(e.nodeName)}return n.body.innerHTML}(t,this._config.allowList,this._config.sanitizeFn):t}_resolvePossibleFunction(t){return _(t,[void 0,this])}_putElementInTemplate(t,e){if(this._config.html)return e.innerHTML="",void e.append(t);e.textContent=t.textContent}}const ts=new Set(["sanitize","allowList","sanitizeFn"]),es="fade",is="show",ns=".tooltip-inner",ss=".modal",os="hide.bs.modal",rs="hover",as="focus",ls="click",cs={AUTO:"auto",TOP:"top",RIGHT:m()?"left":"right",BOTTOM:"bottom",LEFT:m()?"right":"left"},hs={allowList:Kn,animation:!0,boundary:"clippingParents",container:!1,customClass:"",delay:0,fallbackPlacements:["top","right","bottom","left"],html:!1,offset:[0,6],placement:"top",popperConfig:null,sanitize:!0,sanitizeFn:null,selector:!1,template:'<div class="tooltip" role="tooltip"><div class="tooltip-arrow"></div><div class="tooltip-inner"></div></div>',title:"",trigger:"hover focus"},ds={allowList:"object",animation:"boolean",boundary:"(string|element)",container:"(string|element|boolean)",customClass:"(string|function)",delay:"(number|object)",fallbackPlacements:"array",html:"boolean",offset:"(array|string|function)",placement:"(string|function)",popperConfig:"(null|object|function)",sanitize:"boolean",sanitizeFn:"(null|function)",selector:"(string|boolean)",template:"string",title:"(string|element|function)",trigger:"string"};class us extends B{constructor(t,e){if(void 0===yi)throw new TypeError("Bootstrap's tooltips require Popper (https://github.com/floating-ui/popper-docs/blob/main/docs/v2/index.md)");super(t,e),this._isEnabled=!0,this._timeout=0,this._isHovered=null,this._activeTrigger={},this._popper=null,this._templateFactory=null,this._newContent=null,this.tip=null,this._setListeners(),this._config.selector||this._fixTitle()}static get Default(){return hs}static get DefaultType(){return ds}static get NAME(){return"tooltip"}enable(){this._isEnabled=!0}disable(){this._isEnabled=!1}toggleEnabled(){this._isEnabled=!this._isEnabled}toggle(){this._isEnabled&&(this._isShown()?this._leave():this._enter())}dispose(){clearTimeout(this._timeout),P.off(this._element.closest(ss),os,this._hideModalHandler),this._element.getAttribute("data-bs-original-title")&&this._element.setAttribute("title",this._element.getAttribute("data-bs-original-title")),this._disposePopper(),super.dispose()}show(){if("none"===this._element.style.display)throw new Error("Please use show on visible elements");if(!this._isWithContent()||!this._isEnabled)return;const t=P.trigger(this._element,this.constructor.eventName("show")),e=(h(this._element)||this._element.ownerDocument.documentElement).contains(this._element);if(t.defaultPrevented||!e)return;this._disposePopper();const i=this._getTipElement();this._element.setAttribute("aria-describedby",i.getAttribute("id"));const{container:n}=this._config;if(this._element.ownerDocument.documentElement.contains(this.tip)||(n.append(i),P.trigger(this._element,this.constructor.eventName("inserted"))),this._popper=this._createPopper(i),i.classList.add(is),"ontouchstart"in document.documentElement)for(const t of[].concat(...document.body.children))P.on(t,"mouseover",d);this._queueCallback(()=>{P.trigger(this._element,this.constructor.eventName("shown")),!1===this._isHovered&&this._leave(),this._isHovered=!1},this.tip,this._isAnimated())}hide(){if(this._isShown()&&!P.trigger(this._element,this.constructor.eventName("hide")).defaultPrevented){if(this._getTipElement().classList.remove(is),"ontouchstart"in document.documentElement)for(const t of[].concat(...document.body.children))P.off(t,"mouseover",d);this._activeTrigger[ls]=!1,this._activeTrigger[as]=!1,this._activeTrigger[rs]=!1,this._isHovered=null,this._queueCallback(()=>{this._isWithActiveTrigger()||(this._isHovered||this._disposePopper(),this._element.removeAttribute("aria-describedby"),P.trigger(this._element,this.constructor.eventName("hidden")))},this.tip,this._isAnimated())}}update(){this._popper&&this._popper.update()}_isWithContent(){return Boolean(this._getTitle())}_getTipElement(){return this.tip||(this.tip=this._createTipElement(this._newContent||this._getContentForTemplate())),this.tip}_createTipElement(t){const e=this._getTemplateFactory(t).toHtml();if(!e)return null;e.classList.remove(es,is),e.classList.add(`bs-${this.constructor.NAME}-auto`);const i=(t=>{do{t+=Math.floor(1e6*Math.random())}while(document.getElementById(t));return t})(this.constructor.NAME).toString();return e.setAttribute("id",i),this._isAnimated()&&e.classList.add(es),e}setContent(t){this._newContent=t,this._isShown()&&(this._disposePopper(),this.show())}_getTemplateFactory(t){return this._templateFactory?this._templateFactory.changeContent(t):this._templateFactory=new Zn({...this._config,content:t,extraClass:this._resolvePossibleFunction(this._config.customClass)}),this._templateFactory}_getContentForTemplate(){return{[ns]:this._getTitle()}}_getTitle(){return this._resolvePossibleFunction(this._config.title)||this._element.getAttribute("data-bs-original-title")}_initializeOnDelegatedTarget(t){return this.constructor.getOrCreateInstance(t.delegateTarget,this._getDelegateConfig())}_isAnimated(){return this._config.animation||this.tip&&this.tip.classList.contains(es)}_isShown(){return this.tip&&this.tip.classList.contains(is)}_createPopper(t){const e=_(this._config.placement,[this,t,this._element]),i=cs[e.toUpperCase()];return vi(this._element,t,this._getPopperConfig(i))}_getOffset(){const{offset:t}=this._config;return"string"==typeof t?t.split(",").map(t=>Number.parseInt(t,10)):"function"==typeof t?e=>t(e,this._element):t}_resolvePossibleFunction(t){return _(t,[this._element,this._element])}_getPopperConfig(t){const e={placement:t,modifiers:[{name:"flip",options:{fallbackPlacements:this._config.fallbackPlacements}},{name:"offset",options:{offset:this._getOffset()}},{name:"preventOverflow",options:{boundary:this._config.boundary}},{name:"arrow",options:{element:`.${this.constructor.NAME}-arrow`}},{name:"preSetPlacement",enabled:!0,phase:"beforeMain",fn:t=>{this._getTipElement().setAttribute("data-popper-placement",t.state.placement)}}]};return{...e,..._(this._config.popperConfig,[void 0,e])}}_setListeners(){const t=this._config.trigger.split(" ");for(const e of t)if("click"===e)P.on(this._element,this.constructor.eventName("click"),this._config.selector,t=>{const e=this._initializeOnDelegatedTarget(t);e._activeTrigger[ls]=!(e._isShown()&&e._activeTrigger[ls]),e.toggle()});else if("manual"!==e){const t=e===rs?this.constructor.eventName("mouseenter"):this.constructor.eventName("focusin"),i=e===rs?this.constructor.eventName("mouseleave"):this.constructor.eventName("focusout");P.on(this._element,t,this._config.selector,t=>{const e=this._initializeOnDelegatedTarget(t);e._activeTrigger["focusin"===t.type?as:rs]=!0,e._enter()}),P.on(this._element,i,this._config.selector,t=>{const e=this._initializeOnDelegatedTarget(t);e._activeTrigger["focusout"===t.type?as:rs]=e._element.contains(t.relatedTarget),e._leave()})}this._hideModalHandler=()=>{this._element&&this.hide()},P.on(this._element.closest(ss),os,this._hideModalHandler)}_fixTitle(){const t=this._element.getAttribute("title");t&&(this._element.getAttribute("aria-label")||this._element.textContent.trim()||this._element.setAttribute("aria-label",t),this._element.setAttribute("data-bs-original-title",t),this._element.removeAttribute("title"))}_enter(){this._isShown()||this._isHovered?this._isHovered=!0:(this._isHovered=!0,this._setTimeout(()=>{this._isHovered&&this.show()},this._config.delay.show))}_leave(){this._isWithActiveTrigger()||(this._isHovered=!1,this._setTimeout(()=>{this._isHovered||this.hide()},this._config.delay.hide))}_setTimeout(t,e){clearTimeout(this._timeout),this._timeout=setTimeout(t,e)}_isWithActiveTrigger(){return Object.values(this._activeTrigger).includes(!0)}_getConfig(t){const e=H.getDataAttributes(this._element),i=this._element.getAttribute("data-bs-title"),n=this._element.getAttribute("data-bs-content");null!==i&&(e.title=i),null!==n&&(e.content=n);for(const t of Object.keys(e))ts.has(t)&&delete e[t];return t={...e,..."object"==typeof t&&t?t:{}},t=this._mergeConfigObj(t),t=this._configAfterMerge(t),this._typeCheckConfig(t),t}_configAfterMerge(t){return t.container=!1===t.container?document.body:a(t.container),"number"==typeof t.delay&&(t.delay={show:t.delay,hide:t.delay}),"number"==typeof t.title&&(t.title=t.title.toString()),"number"==typeof t.content&&(t.content=t.content.toString()),t}_getDelegateConfig(){const t={};for(const[e,i]of Object.entries(this._config))this.constructor.Default[e]!==i&&(t[e]=i);return t.selector=!1,t.trigger="manual",t}_disposePopper(){this._popper&&(this._popper.destroy(),this._popper=null),this.tip&&(this.tip.remove(),this.tip=null)}static jQueryInterface(t){return this.each(function(){const e=us.getOrCreateInstance(this,t);if("string"==typeof t){if(void 0===e[t])throw new TypeError(`No method named "${t}"`);e[t]()}})}}g(us);const fs=".popover-header",ps=".popover-body",ms={...us.Default,content:"",offset:[0,8],placement:"right",template:'<div class="popover" role="tooltip"><div class="popover-arrow"></div><h3 class="popover-header"></h3><div class="popover-body"></div></div>',trigger:"click"},gs={...us.DefaultType,content:"(null|string|element|function)"};class _s extends us{static get Default(){return ms}static get DefaultType(){return gs}static get NAME(){return"popover"}_isWithContent(){return this._getTitle()||this._getContent()}_getContentForTemplate(){return{[fs]:this._getTitle(),[ps]:this._getContent()}}_getContent(){return this._resolvePossibleFunction(this._config.content)}static jQueryInterface(t){return this.each(function(){const e=_s.getOrCreateInstance(this,t);if("string"==typeof t){if(void 0===e[t])throw new TypeError(`No method named "${t}"`);e[t]()}})}}g(_s);const bs=".bs.scrollspy",vs=`activate${bs}`,ys=`click${bs}`,ws=`load${bs}.data-api`,As="active",Es="[href]",Ts=".nav-link",Cs=`${Ts}, .nav-item > ${Ts}, .list-group-item`,Os={offset:null,rootMargin:"0px 0px -25%",smoothScroll:!1,target:null,threshold:[.1,.5,1]},xs={offset:"(number|null)",rootMargin:"string",smoothScroll:"boolean",target:"element",threshold:"array"};class ks extends B{constructor(t,e){super(t,e),this._targetLinks=new Map,this._observableSections=new Map,this._rootElement="visible"===getComputedStyle(this._element).overflowY?null:this._element,this._activeTarget=null,this._observer=null,this._previousScrollData={visibleEntryTop:0,parentScrollTop:0},this.refresh()}static get Default(){return Os}static get DefaultType(){return xs}static get NAME(){return"scrollspy"}refresh(){this._initializeTargetsAndObservables(),this._maybeEnableSmoothScroll(),this._observer?this._observer.disconnect():this._observer=this._getNewObserver();for(const t of this._observableSections.values())this._observer.observe(t)}dispose(){this._observer.disconnect(),super.dispose()}_configAfterMerge(t){return t.target=a(t.target)||document.body,t.rootMargin=t.offset?`${t.offset}px 0px -30%`:t.rootMargin,"string"==typeof t.threshold&&(t.threshold=t.threshold.split(",").map(t=>Number.parseFloat(t))),t}_maybeEnableSmoothScroll(){this._config.smoothScroll&&(P.off(this._config.target,ys),P.on(this._config.target,ys,Es,t=>{const e=this._observableSections.get(t.delegateTarget.hash);if(e){t.preventDefault();const i=this._rootElement||window,n=e.offsetTop-this._element.offsetTop;if(i.scrollTo)return void i.scrollTo({top:n,behavior:"smooth"});i.scrollTop=n}}))}_getNewObserver(){const t={root:this._rootElement,threshold:this._config.threshold,rootMargin:this._config.rootMargin};return new IntersectionObserver(t=>this._observerCallback(t),t)}_observerCallback(t){const e=t=>this._targetLinks.get(`#${t.target.id}`),i=t=>{this._previousScrollData.visibleEntryTop=t.target.offsetTop,this._process(e(t))},n=(this._rootElement||document.documentElement).scrollTop,s=n>=this._previousScrollData.parentScrollTop;this._previousScrollData.parentScrollTop=n;for(const o of t){if(!o.isIntersecting){this._activeTarget=null,this._clearActiveClass(e(o));continue}const t=o.target.offsetTop>=this._previousScrollData.visibleEntryTop;if(s&&t){if(i(o),!n)return}else s||t||i(o)}}_initializeTargetsAndObservables(){this._targetLinks=new Map,this._observableSections=new Map;const t=R.find(Es,this._config.target);for(const e of t){if(!e.hash||c(e))continue;const t=R.findOne(decodeURI(e.hash),this._element);l(t)&&(this._targetLinks.set(decodeURI(e.hash),e),this._observableSections.set(e.hash,t))}}_process(t){this._activeTarget!==t&&(this._clearActiveClass(this._config.target),this._activeTarget=t,t.classList.add(As),this._activateParents(t),P.trigger(this._element,vs,{relatedTarget:t}))}_activateParents(t){if(t.classList.contains("dropdown-item"))R.findOne(".dropdown-toggle",t.closest(".dropdown")).classList.add(As);else for(const e of R.parents(t,".nav, .list-group"))for(const t of R.prev(e,Cs))t.classList.add(As)}_clearActiveClass(t){t.classList.remove(As);const e=R.find(`${Es}.${As}`,t);for(const t of e)t.classList.remove(As)}static jQueryInterface(t){return this.each(function(){const e=ks.getOrCreateInstance(this,t);if("string"==typeof t){if(void 0===e[t]||t.startsWith("_")||"constructor"===t)throw new TypeError(`No method named "${t}"`);e[t]()}})}}P.on(window,ws,()=>{for(const t of R.find('[data-bs-spy="scroll"]'))ks.getOrCreateInstance(t)}),g(ks);const Ls=".bs.tab",Ss=`hide${Ls}`,Ds=`hidden${Ls}`,$s=`show${Ls}`,Is=`shown${Ls}`,Ns=`click${Ls}`,Ps=`keydown${Ls}`,Ms=`load${Ls}`,js="ArrowLeft",Fs="ArrowRight",Hs="ArrowUp",Ws="ArrowDown",Bs="Home",zs="End",Rs="active",qs="fade",Vs="show",Ks=".dropdown-toggle",Xs=`:not(${Ks})`,Qs='[data-bs-toggle="tab"], [data-bs-toggle="pill"], [data-bs-toggle="list"]',Ys=`.nav-link${Xs}, .list-group-item${Xs}, [role="tab"]${Xs}, ${Qs}`,Us=`.${Rs}[data-bs-toggle="tab"], .${Rs}[data-bs-toggle="pill"], .${Rs}[data-bs-toggle="list"]`;class Gs extends B{constructor(t){super(t),this._parent=this._element.closest('.list-group, .nav, [role="tablist"]'),this._parent&&(this._setInitialAttributes(this._parent,this._getChildren()),P.on(this._element,Ps,t=>this._keydown(t)))}static get NAME(){return"tab"}show(){const t=this._element;if(this._elemIsActive(t))return;const e=this._getActiveElem(),i=e?P.trigger(e,Ss,{relatedTarget:t}):null;P.trigger(t,$s,{relatedTarget:e}).defaultPrevented||i&&i.defaultPrevented||(this._deactivate(e,t),this._activate(t,e))}_activate(t,e){t&&(t.classList.add(Rs),this._activate(R.getElementFromSelector(t)),this._queueCallback(()=>{"tab"===t.getAttribute("role")?(t.removeAttribute("tabindex"),t.setAttribute("aria-selected",!0),this._toggleDropDown(t,!0),P.trigger(t,Is,{relatedTarget:e})):t.classList.add(Vs)},t,t.classList.contains(qs)))}_deactivate(t,e){t&&(t.classList.remove(Rs),t.blur(),this._deactivate(R.getElementFromSelector(t)),this._queueCallback(()=>{"tab"===t.getAttribute("role")?(t.setAttribute("aria-selected",!1),t.setAttribute("tabindex","-1"),this._toggleDropDown(t,!1),P.trigger(t,Ds,{relatedTarget:e})):t.classList.remove(Vs)},t,t.classList.contains(qs)))}_keydown(t){if(![js,Fs,Hs,Ws,Bs,zs].includes(t.key))return;t.stopPropagation(),t.preventDefault();const e=this._getChildren().filter(t=>!c(t));let i;if([Bs,zs].includes(t.key))i=e[t.key===Bs?0:e.length-1];else{const n=[Fs,Ws].includes(t.key);i=v(e,t.target,n,!0)}i&&(i.focus({preventScroll:!0}),Gs.getOrCreateInstance(i).show())}_getChildren(){return R.find(Ys,this._parent)}_getActiveElem(){return this._getChildren().find(t=>this._elemIsActive(t))||null}_setInitialAttributes(t,e){this._setAttributeIfNotExists(t,"role","tablist");for(const t of e)this._setInitialAttributesOnChild(t)}_setInitialAttributesOnChild(t){t=this._getInnerElement(t);const e=this._elemIsActive(t),i=this._getOuterElement(t);t.setAttribute("aria-selected",e),i!==t&&this._setAttributeIfNotExists(i,"role","presentation"),e||t.setAttribute("tabindex","-1"),this._setAttributeIfNotExists(t,"role","tab"),this._setInitialAttributesOnTargetPanel(t)}_setInitialAttributesOnTargetPanel(t){const e=R.getElementFromSelector(t);e&&(this._setAttributeIfNotExists(e,"role","tabpanel"),t.id&&this._setAttributeIfNotExists(e,"aria-labelledby",`${t.id}`))}_toggleDropDown(t,e){const i=this._getOuterElement(t);if(!i.classList.contains("dropdown"))return;const n=(t,n)=>{const s=R.findOne(t,i);s&&s.classList.toggle(n,e)};n(Ks,Rs),n(".dropdown-menu",Vs),i.setAttribute("aria-expanded",e)}_setAttributeIfNotExists(t,e,i){t.hasAttribute(e)||t.setAttribute(e,i)}_elemIsActive(t){return t.classList.contains(Rs)}_getInnerElement(t){return t.matches(Ys)?t:R.findOne(Ys,t)}_getOuterElement(t){return t.closest(".nav-item, .list-group-item")||t}static jQueryInterface(t){return this.each(function(){const e=Gs.getOrCreateInstance(this);if("string"==typeof t){if(void 0===e[t]||t.startsWith("_")||"constructor"===t)throw new TypeError(`No method named "${t}"`);e[t]()}})}}P.on(document,Ns,Qs,function(t){["A","AREA"].includes(this.tagName)&&t.preventDefault(),c(this)||Gs.getOrCreateInstance(this).show()}),P.on(window,Ms,()=>{for(const t of R.find(Us))Gs.getOrCreateInstance(t)}),g(Gs);const Js=".bs.toast",Zs=`mouseover${Js}`,to=`mouseout${Js}`,eo=`focusin${Js}`,io=`focusout${Js}`,no=`hide${Js}`,so=`hidden${Js}`,oo=`show${Js}`,ro=`shown${Js}`,ao="hide",lo="show",co="showing",ho={animation:"boolean",autohide:"boolean",delay:"number"},uo={animation:!0,autohide:!0,delay:5e3};class fo extends B{constructor(t,e){super(t,e),this._timeout=null,this._hasMouseInteraction=!1,this._hasKeyboardInteraction=!1,this._setListeners()}static get Default(){return uo}static get DefaultType(){return ho}static get NAME(){return"toast"}show(){P.trigger(this._element,oo).defaultPrevented||(this._clearTimeout(),this._config.animation&&this._element.classList.add("fade"),this._element.classList.remove(ao),u(this._element),this._element.classList.add(lo,co),this._queueCallback(()=>{this._element.classList.remove(co),P.trigger(this._element,ro),this._maybeScheduleHide()},this._element,this._config.animation))}hide(){this.isShown()&&(P.trigger(this._element,no).defaultPrevented||(this._element.classList.add(co),this._queueCallback(()=>{this._element.classList.add(ao),this._element.classList.remove(co,lo),P.trigger(this._element,so)},this._element,this._config.animation)))}dispose(){this._clearTimeout(),this.isShown()&&this._element.classList.remove(lo),super.dispose()}isShown(){return this._element.classList.contains(lo)}_maybeScheduleHide(){this._config.autohide&&(this._hasMouseInteraction||this._hasKeyboardInteraction||(this._timeout=setTimeout(()=>{this.hide()},this._config.delay)))}_onInteraction(t,e){switch(t.type){case"mouseover":case"mouseout":this._hasMouseInteraction=e;break;case"focusin":case"focusout":this._hasKeyboardInteraction=e}if(e)return void this._clearTimeout();const i=t.relatedTarget;this._element===i||this._element.contains(i)||this._maybeScheduleHide()}_setListeners(){P.on(this._element,Zs,t=>this._onInteraction(t,!0)),P.on(this._element,to,t=>this._onInteraction(t,!1)),P.on(this._element,eo,t=>this._onInteraction(t,!0)),P.on(this._element,io,t=>this._onInteraction(t,!1))}_clearTimeout(){clearTimeout(this._timeout),this._timeout=null}static jQueryInterface(t){return this.each(function(){const e=fo.getOrCreateInstance(this,t);if("string"==typeof t){if(void 0===e[t])throw new TypeError(`No method named "${t}"`);e[t](this)}})}}return q(fo),g(fo),{Alert:Q,Button:U,Carousel:St,Collapse:qt,Dropdown:Vi,Modal:xn,Offcanvas:Vn,Popover:_s,ScrollSpy:ks,Tab:Gs,Toast:fo,Tooltip:us}});

;