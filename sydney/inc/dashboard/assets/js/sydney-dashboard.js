/**
 * Sticky-kit v1.1.3 | MIT | Leaf Corcoran 2015 | http://leafo.net
 * 
 * @cc_on 
 * 
 */
(function(){var c,f;c=window.jQuery;f=c(window);c.fn.stick_in_parent=function(b){var A,w,J,n,B,K,p,q,L,k,E,t;null==b&&(b={});t=b.sticky_class;B=b.inner_scrolling;E=b.recalc_every;k=b.parent;q=b.offset_top;p=b.spacer;w=b.bottoming;null==q&&(q=0);null==k&&(k=void 0);null==B&&(B=!0);null==t&&(t="is_stuck");A=c(document);null==w&&(w=!0);L=function(a){var b;return window.getComputedStyle?(a=window.getComputedStyle(a[0]),b=parseFloat(a.getPropertyValue("width"))+parseFloat(a.getPropertyValue("margin-left"))+
parseFloat(a.getPropertyValue("margin-right")),"border-box"!==a.getPropertyValue("box-sizing")&&(b+=parseFloat(a.getPropertyValue("border-left-width"))+parseFloat(a.getPropertyValue("border-right-width"))+parseFloat(a.getPropertyValue("padding-left"))+parseFloat(a.getPropertyValue("padding-right"))),b):a.outerWidth(!0)};J=function(a,b,n,C,F,u,r,G){var v,H,m,D,I,d,g,x,y,z,h,l;if(!a.data("sticky_kit")){a.data("sticky_kit",!0);I=A.height();g=a.parent();null!=k&&(g=g.closest(k));if(!g.length)throw"failed to find stick parent";
v=m=!1;(h=null!=p?p&&a.closest(p):c("<div />"))&&h.css("position",a.css("position"));x=function(){var d,f,e;if(!G&&(I=A.height(),d=parseInt(g.css("border-top-width"),10),f=parseInt(g.css("padding-top"),10),b=parseInt(g.css("padding-bottom"),10),n=g.offset().top+d+f,C=g.height(),m&&(v=m=!1,null==p&&(a.insertAfter(h),h.detach()),a.css({position:"",top:"",width:"",bottom:""}).removeClass(t),e=!0),F=a.offset().top-(parseInt(a.css("margin-top"),10)||0)-q,u=a.outerHeight(!0),r=a.css("float"),h&&h.css({width:L(a),
height:u,display:a.css("display"),"vertical-align":a.css("vertical-align"),"float":r}),e))return l()};x();if(u!==C)return D=void 0,d=q,z=E,l=function(){var c,l,e,k;if(!G&&(e=!1,null!=z&&(--z,0>=z&&(z=E,x(),e=!0)),e||A.height()===I||x(),e=f.scrollTop(),null!=D&&(l=e-D),D=e,m?(w&&(k=e+u+d>C+n,v&&!k&&(v=!1,a.css({position:"fixed",bottom:"",top:d}).trigger("sticky_kit:unbottom"))),e<F&&(m=!1,d=q,null==p&&("left"!==r&&"right"!==r||a.insertAfter(h),h.detach()),c={position:"",width:"",top:""},a.css(c).removeClass(t).trigger("sticky_kit:unstick")),
B&&(c=f.height(),u+q>c&&!v&&(d-=l,d=Math.max(c-u,d),d=Math.min(q,d),m&&a.css({top:d+"px"})))):e>F&&(m=!0,c={position:"fixed",top:d},c.width="border-box"===a.css("box-sizing")?a.outerWidth()+"px":a.width()+"px",a.css(c).addClass(t),null==p&&(a.after(h),"left"!==r&&"right"!==r||h.append(a)),a.trigger("sticky_kit:stick")),m&&w&&(null==k&&(k=e+u+d>C+n),!v&&k)))return v=!0,"static"===g.css("position")&&g.css({position:"relative"}),a.css({position:"absolute",bottom:b,top:"auto"}).trigger("sticky_kit:bottom")},
y=function(){x();return l()},H=function(){G=!0;f.off("touchmove",l);f.off("scroll",l);f.off("resize",y);c(document.body).off("sticky_kit:recalc",y);a.off("sticky_kit:detach",H);a.removeData("sticky_kit");a.css({position:"",bottom:"",top:"",width:""});g.position("position","");if(m)return null==p&&("left"!==r&&"right"!==r||a.insertAfter(h),h.remove()),a.removeClass(t)},f.on("touchmove",l),f.on("scroll",l),f.on("resize",y),c(document.body).on("sticky_kit:recalc",y),a.on("sticky_kit:detach",H),setTimeout(l,
0)}};n=0;for(K=this.length;n<K;n++)b=this[n],J(c(b));return this}}).call(this);

(function ($) {

	'use strict';

	$(document).ready(function () {

		// Globals
		var $body = $('body');

		// Dashboard hero re-position
		var $header = $('.wp-header-end');
		var $notice = $('.sydney-dashboard-notice');

		if ($header.length && $notice.length) {
			$header.after($notice);
			$notice.addClass('show');
		}

		// Dashboard hero dismissable
		var $dismissable = $('.sydney-dashboard-dismissable');

		if ($dismissable.length) {

			$dismissable.on('click', function () {

				$dismissable.parent().hide();

				$.post(window.sydney_dashboard.ajax_url, {
					action: 'sydney_dismissed_handler',
					nonce: window.sydney_dashboard.nonce,
					notice: $dismissable.data('notice'),
				});

			});

		}

		//Templates builder
		const $template_save = $('#save-templates');

		if ($template_save.length) {

			//A second click before the first save answers would post the same
			//revision again, and its refusal would read as a change made elsewhere.
			var template_saving = false;

			$template_save.on('click', function (e) {

				e.preventDefault();

				//Nothing has changed since the last save, so there is nothing to store.
				if (this.disabled || template_saving) {
					return;
				}

				template_saving = true;

				$( this ).html( '<i class="dashicons dashicons-update-alt"></i>' + window.sydney_dashboard.i18n.saving );

				var data = [];

				$('#template-builder .template-item').each(function() {

					var id 				= $(this).data('id');
					var template_name 	= $(this).find('input[name="template_name"]').val();
					var conditions 		= $(this).find('input[name="conditions"]').val();

					var header 			= $(this).find('input[name="header"]').val();
					var header_builder 	= $(this).find('.template-part.header').data('page-builder');

					//Stored on the header part rather than in this row, but posted
					//from here so one Save covers the whole card.
					var header_sticky 		= $(this).find('input[name="header_sticky"]').val();
					var header_transparent 	= $(this).find('input[name="header_transparent"]').val();

					var page_title 			= $(this).find('input[name="page_title"]').val();
					var page_title_builder 	= $(this).find('.template-part.page_title').data('page-builder');

					var content 		= $(this).find('input[name="content"]').val();
					var content_builder = $(this).find('.template-part.content').data('page-builder');

					var footer 			= $(this).find('input[name="footer"]').val();
					var footer_builder 	= $(this).find('.template-part.footer').data('page-builder');

					var template_item = {
						id: id,
						template_name: template_name,
						header: header,
						header_builder: header_builder,
						header_sticky: header_sticky,
						header_transparent: header_transparent,
						page_title: page_title,
						page_title_builder: page_title_builder,
						content: content,
						content_builder: content_builder,
						footer: footer,
						footer_builder: footer_builder,
						conditions: conditions
					};

					data.push(template_item);
				});		
			

				$.post( window.sydney_dashboard.ajax_url, {
					action: 'sydney_template_builder_data',
					data: data,
					//The stored templates this tab was built from. The save is
					//refused when another writer has changed them since.
					revision: $('#sydney-templates-revision').val(),
					nonce: window.sydney_dashboard.nonce,
				}, function ( response ) {
					if( response.success ) {
						//This save changed the stored templates, so the next save
						//from this tab has to carry their new revision.
						$('#sydney-templates-revision').val(response.data.revision);

						$template_save.html(window.sydney_dashboard.i18n.saved);

						$('#save-templates').addClass('saved');

						//The DOM now matches the saved option, so there is nothing to
						//save or discard until the next change.
						$('#save-templates').prop('disabled', true);
						$('#discard-templates').prop('disabled', true);

						setTimeout(function () {
							$template_save.html(window.sydney_dashboard.i18n.save);
							$template_save.blur();
						},2000);
					} else if ( response.data && 'stale_revision' === response.data.code ) {
						show_stale_dialog();
					} else {
						save_failed();
					}
				}).fail(function () {
					save_failed();
				}).always(function () {
					template_saving = false;
				});

				// Nothing was stored, so the 'saved' class stays off and the
				// unsaved-changes warning stays armed.
				function save_failed() {
					$template_save.html(window.sydney_dashboard.i18n.error);

					setTimeout(function () {
						$template_save.html(window.sydney_dashboard.i18n.save);
						$template_save.blur();
					},2000);
				}

				//Another writer saved the templates after this tab loaded. Saving
				//this list would drop what it added, so the way on is a reload.
				function show_stale_dialog() {
					var i18n = window.sydney_dashboard.i18n;

					$template_save.html(i18n.save);

					template_confirm({
						title:         i18n.stale_title,
						message:       i18n.stale_message,
						confirm_label: i18n.stale_button,
						trigger:       $template_save[0]
					}, function () {

						//Disarm the unsaved changes warning before navigating away.
						$('#save-templates').addClass('saved');

						var url = new URL(window.location.href);
						url.hash = '';
						url.searchParams.set('tab', 'builder');

						window.location.replace(url.href);

					});
				}
			});
		}

		//Did this click land outside the dialog's box?
		//
		//A <dialog> reports itself as the click target for both its backdrop and
		//its own padding, so testing the target alone dismisses the dialog when
		//the user clicks the padding around its contents. Only the geometry can
		//tell the two apart.
		function is_backdrop_click(dialog, e) {

			//A keyboard-activated button fires a click carrying no coordinates,
			//which would otherwise read as a point outside every box.
			if (!e.detail) {
				return false;
			}

			var rect = dialog.getBoundingClientRect();

			return e.clientX < rect.left || e.clientX > rect.right ||
				e.clientY < rect.top || e.clientY > rect.bottom;
		}

		//Shared confirm step for the destructive builder actions. Callers hand over
		//the copy plus a callback holding the destructive work, so nothing happens
		//until the confirm button is clicked - Cancel, Esc and a backdrop click all
		//dismiss and drop the callback untouched.
		var $confirm_dialog  = $('#sydney-template-builder-confirm');
		var confirm_callback = null; //pending destructive action
		var confirm_trigger  = null; //control focus goes back to when cancelled

		function close_confirm_dialog() {
			var dialog = $confirm_dialog[0];

			if (!dialog) {
				return;
			}

			if (typeof dialog.close === 'function' && dialog.open) {
				dialog.close();
			} else {
				dialog.removeAttribute('open');
			}
		}

		function template_confirm(options, on_confirm) {
			var dialog = $confirm_dialog[0];

			//The dashboard page prints the dialog after its tabs. Without it, fall
			//back to the browser confirm rather than running the action unchallenged.
			if (!dialog) {
				if (window.confirm(options.message)) {
					on_confirm();
				}

				return;
			}

			confirm_callback = on_confirm;
			confirm_trigger  = options.trigger || null;

			$confirm_dialog.find('.sydney-confirm-dialog-title').text(options.title);
			$confirm_dialog.find('.sydney-confirm-dialog-message').text(options.message);
			$confirm_dialog.find('.sydney-confirm-dialog-confirm').text(options.confirm_label);

			if (typeof dialog.showModal === 'function') {
				dialog.showModal();
			} else {
				dialog.setAttribute('open', '');
			}

			//Destructive confirm, so the safe choice takes focus.
			$confirm_dialog.find('.sydney-confirm-dialog-cancel').trigger('focus');
		}

		//Delegated, so these are bound once no matter how often the dialog is
		//opened and closed.
		$(document).on('click', '#sydney-template-builder-confirm .sydney-confirm-dialog-confirm', function () {
			var callback = confirm_callback;

			//Taken before closing, so the 'close' handler below sees a confirm
			//rather than a cancel.
			confirm_callback = null;
			confirm_trigger  = null;

			close_confirm_dialog();

			if (typeof callback === 'function') {
				callback();
			}
		});

		$(document).on('click', '#sydney-template-builder-confirm .sydney-confirm-dialog-cancel', function () {
			close_confirm_dialog();
		});

		//A click outside the card landed on the backdrop, so treat it as a dismissal.
		$(document).on('click', '#sydney-template-builder-confirm', function (e) {
			if (is_backdrop_click(this, e)) {
				close_confirm_dialog();
			}
		});

		//'close' also covers Esc. Anything reaching here still holding the callback
		//was cancelled, so the action is dropped and focus goes back to the
		//trigger. The event doesn't bubble, so it can't be delegated.
		if ($confirm_dialog.length) {
			$confirm_dialog[0].addEventListener('close', function () {
				confirm_callback = null;

				if (confirm_trigger) {
					$(confirm_trigger).trigger('focus');
					confirm_trigger = null;
				}
			});
		}

		//Watch tutorial plays inside the dashboard. The iframe stays srcless
		//until the link is clicked and is cleared again on close, which is
		//also what stops the audio.
		var $video_dialog = $('#sydney-tutorial-dialog');
		var video_trigger = null; //control focus goes back to on close

		function close_video_dialog() {
			var dialog = $video_dialog[0];

			if (!dialog) {
				return;
			}

			if (typeof dialog.close === 'function' && dialog.open) {
				dialog.close();
			} else {
				dialog.removeAttribute('open');
			}
		}

		$(document).on('click', '.template-builder-tutorial', function (e) {
			var dialog = $video_dialog[0];

			//Without the dialog the link keeps working as a plain link.
			if (!dialog) {
				return;
			}

			e.preventDefault();

			video_trigger = this;

			$video_dialog.find('.sydney-video-dialog-iframe').attr('src', $(this).attr('data-video-embed'));

			if (typeof dialog.showModal === 'function') {
				dialog.showModal();
			} else {
				dialog.setAttribute('open', '');
			}
		});

		$(document).on('click', '#sydney-tutorial-dialog .sydney-confirm-dialog-cancel', function () {
			close_video_dialog();
		});

		//A click outside the card landed on the backdrop, so treat it as a dismissal.
		$(document).on('click', '#sydney-tutorial-dialog', function (e) {
			if (is_backdrop_click(this, e)) {
				close_video_dialog();
			}
		});

		//'close' also covers Esc.
		if ($video_dialog.length) {
			$video_dialog[0].addEventListener('close', function () {
				$video_dialog.find('.sydney-video-dialog-iframe').removeAttr('src');

				if (video_trigger) {
					$(video_trigger).trigger('focus');
					video_trigger = null;
				}
			});
		}

		//Header Options. The values belong to the header part rather than to the
		//card, but they are held in the card's hidden inputs until Save Changes
		//posts them - so Discard reverts them with everything else. Cancel, Esc
		//and a backdrop click leave the inputs untouched.
		var $header_options_dialog = $('#sydney-header-options-dialog');
		var header_options_part    = null; //.template-part the dialog was opened from
		var header_options_trigger = null;

		function close_header_options_dialog() {
			var dialog = $header_options_dialog[0];

			if (!dialog) {
				return;
			}

			if (typeof dialog.close === 'function' && dialog.open) {
				dialog.close();
			} else {
				dialog.removeAttribute('open');
			}
		}

		//The options are stored per part, so every card holding that part has to
		//move together. Left to drift, two cards would post different values for
		//the same part and the last row saved would decide it.
		function sync_header_options(part_id, options) {

			if (!part_id) {
				return;
			}

			$('#template-builder .template-part.header').each(function () {
				var $part = $(this);

				if ($part.find('input[name="header"]').val() !== part_id) {
					return;
				}

				$part.find('input[name="header_sticky"]').val(options.sticky);
				$part.find('input[name="header_transparent"]').val(options.transparent);
			});

			//The pickers seed a card's inputs when a part is picked, so they carry
			//the same values - otherwise the next card to pick this part would seed
			//itself from the page load and revert what was just applied.
			$('.existing-parts-item[data-id="' + part_id + '"]')
				.attr('data-header-sticky', options.sticky)
				.attr('data-header-transparent', options.transparent);
		}

		$(document).on('click', '.part-options .header-options', function () {
			var dialog = $header_options_dialog[0];
			var $part  = $(this).closest('.template-part');

			close_part_menus();

			if (!dialog) {
				return;
			}

			header_options_part    = $part;
			header_options_trigger = this;

			$header_options_dialog.find('input[name="header_sticky"]')
				.prop('checked', $part.find('input[name="header_sticky"]').val() === '1');
			$header_options_dialog.find('input[name="header_transparent"]')
				.prop('checked', $part.find('input[name="header_transparent"]').val() === '1');

			if (typeof dialog.showModal === 'function') {
				dialog.showModal();
			} else {
				dialog.setAttribute('open', '');
			}
		});

		$(document).on('click', '#sydney-header-options-dialog .sydney-options-dialog-apply', function () {
			var $part = header_options_part;

			if (!$part) {
				close_header_options_dialog();

				return;
			}

			var options = {
				sticky:      $header_options_dialog.find('input[name="header_sticky"]').is(':checked') ? '1' : '0',
				transparent: $header_options_dialog.find('input[name="header_transparent"]').is(':checked') ? '1' : '0'
			};

			sync_header_options($part.find('input[name="header"]').val(), options);

			//Taken before closing, so the 'close' handler below sees an applied
			//change rather than a dismissal.
			header_options_part = null;

			close_header_options_dialog();

			save_notice();
		});

		$(document).on('click', '#sydney-header-options-dialog .sydney-confirm-dialog-cancel', function () {
			close_header_options_dialog();
		});

		//A click outside the card landed on the backdrop, so treat it as a dismissal.
		$(document).on('click', '#sydney-header-options-dialog', function (e) {
			if (is_backdrop_click(this, e)) {
				close_header_options_dialog();
			}
		});

		//'close' also covers Esc. Focus goes back to the row that opened it. The
		//event doesn't bubble, so it can't be delegated.
		if ($header_options_dialog.length) {
			$header_options_dialog[0].addEventListener('close', function () {
				header_options_part = null;

				if (header_options_trigger) {
					$(header_options_trigger).trigger('focus');
					header_options_trigger = null;
				}
			});
		}

		//Discard unsaved template changes. The builder is rendered from the saved
		//option, so a reload is the revert. The tab is kept through the 'tab' query
		//arg, which the dashboard already resolves server side.
		const $template_discard = $('#discard-templates');

		if ($template_discard.length) {

			$template_discard.on('click', function (e) {

				e.preventDefault();

				//A disabled button fires no click of its own, but a scripted one can
				//still land here and there is nothing to discard in that state.
				if (this.disabled) {
					return;
				}

				var i18n = window.sydney_dashboard.i18n;

				template_confirm({
					title:         i18n.confirm_discard_title,
					message:       i18n.confirm_discard_message,
					confirm_label: i18n.confirm_discard_button,
					trigger:       this
				}, function () {

					//Disarm the unsaved changes warning before navigating away.
					$('#save-templates').addClass('saved');

					var url = new URL(window.location.href);
					url.hash = '';
					url.searchParams.set('tab', 'builder');

					window.location.replace(url.href);

				});

			});

		}
		
			// Add new template
			const $add_template = $('#add-new-template');

			if ($add_template.length) {

				$('#add-new-template').on('click', function() {
					//Cloned from the blank prototype rather than from the Global card, so
					//there is nothing to undo - only the id has to be filled in.
					var $template_item = $('#template-builder-blank .template-item').first().clone();

					$template_item.attr('data-id', 'sydney-template-' + Math.random().toString(36).slice(2));

					$template_item.appendTo('#template-builder');

					refresh_part_sub_labels();
					refresh_applies_to();

					$template_item.find('input[name="template_name"]').trigger('focus');

					save_notice();
				});

			}


			//The popover animates its own height, so switching panels means handing it
			//the height of the one it is sliding to. Measured rather than hardcoded:
			//how many parts exist, and whether Elementor is installed, both vary.
			function part_menu_view( $menu, view ) {
				//The Coming Soon menu has two panels: the builders, then the designs.
				var views = $menu.hasClass('sydney-coming-soon-menu') ? { builder: 0, designs: 1 } : { menu: 0, list: 1, builder: 2 };
				var index = views[ view ] || 0;

				$menu.attr('data-view', view);
				$menu.css('height', $menu.find('.part-menu-panel').eq( index ).outerHeight());
			}

			function close_part_menus() {
				$('.part-menu.open').removeClass('open').removeAttr('data-view').css('height', '');

				//The menu clips its own overflow to hide the panels either side of
				//the one in view, so the arrow pointing back at the ellipsis is drawn
				//by the row instead and tracks the open state from here.
				$('.template-part.part-menu-open').removeClass('part-menu-open');
			}

			//One open at a time, and every open starts at the top level.
			function part_menu_toggle( $part ) {
				var $menu    = $part.find('.part-menu').first();
				var was_open = $menu.hasClass('open');

				close_part_menus();

				if ( ! was_open ) {
					$menu.addClass('open');
					$part.addClass('part-menu-open');
					part_menu_view( $menu, 'menu' );
				}
			}

			$(document).on('click', '.part-options-toggle', function() {
				part_menu_toggle( $( this ).closest('.template-part') );
			});

			//The part title is the affordance the old "Select %s" label used to be,
			//so it opens the same options menu the ellipsis does - an unset part to
			//pick one, a set part to edit or reset it.
			$(document).on('click', '.template-part-inner .part-title, .template-part-inner .part-sub-label', function() {
				part_menu_toggle( $( this ).closest('.template-part') );
			});

			//Registered once here rather than per open, which is what the panels used
			//to do - each open stacked another global listener that never came off.
			$(document).on('click.sydneyPartMenu', function(e) {
				if ( ! $(e.target).closest('.part-menu, .part-options-toggle, .part-title, .part-sub-label, .sydney-coming-soon-page-toggle, .sydney-coming-soon-change').length ) {
					close_part_menus();
				}
			});

			$(document).on('click', '.part-menu-back', function() {
				part_menu_view( $( this ).closest('.part-menu'), 'menu' );
			});

			//delete
			$(document).on('click', '.template-options .delete-template', function(e) {
				e.preventDefault();

				var $template_item = $(this).closest('.template-item');
				var i18n           = window.sydney_dashboard.i18n;

				template_confirm({
					title:         i18n.confirm_delete_title,
					message:       i18n.confirm_delete_message,
					confirm_label: i18n.confirm_delete_button,
					trigger:       this
				}, function () {

					$template_item.fadeOut(300, function() {
						$(this).remove();
					} );

					save_notice();

				});
			});

			$( '#template-builder' ).sortable({
				opacity: 0.6,
				revert: true,
				animation: 150,
				cursor: 'move',
				cancel: '.not-sortable',
				handle: '.sort-handle',
			});

			//"Header" becomes "Header (1)", and duplicating that gives "Header (2)" -
			//the counter is re-derived from the base name rather than nested.
			function unique_template_name( name ) {
				name = $.trim( name || '' );

				if ( ! name ) {
					return name;
				}

				var taken = {};

				$('#template-builder .template-item input[name="template_name"]').each(function() {
					taken[ $.trim( $(this).val() || '' ) ] = true;
				});

				if ( ! taken[ name ] ) {
					return name;
				}

				var base 	= name.replace(/\s*\(\d+\)$/, '');
				var index 	= 1;

				while ( taken[ base + ' (' + index + ')' ] ) {
					index++;
				}

				return base + ' (' + index + ')';
			}

			//duplicate
			$(document).on('click', '.template-options .duplicate-template', function(e) {
				e.preventDefault();

				//The outside-click close runs after this handler, so an open part menu
				//would be cloned open.
				close_part_menus();

				var $source 		= $(this).closest('.template-item');
				var $template_item 	= $source.clone();

				$template_item.attr('data-id', 'sydney-template-' + Math.random().toString(36).slice(2)); //replace id

				//Read off the source: cloning an input copies its value attribute, not
				//whatever has been typed into it since.
				$template_item.find('input[name="template_name"]').val(
					unique_template_name( $source.find('input[name="template_name"]').val() )
				);

				$template_item.insertAfter($(this).closest('.template-item')).hide().fadeIn(300);

				refresh_part_sub_labels();
				refresh_applies_to();

				save_notice();
			});


			//select existing
			$(document).on('click', '.part-options .select-existing', function() {
				part_menu_view( $(this).closest('.part-menu'), 'list' );
			});

			//PHP prints every picker from one snapshot taken on load, so a part made
			//in this session has to be added to them by hand. Every picker, not just
			//the row that made it - including the blank card Add Template clones,
			//which came from the same snapshot.
			function add_part_to_pickers( id, title, page_builder ) {
				$('.existing-parts-wrapper').each(function() {
					var $wrapper 	= $(this);
					var $list 		= $wrapper.find('.existing-parts-list');

					//The first part on a site replaces the empty notice.
					if ( ! $list.length ) {
						$wrapper.find('.part-menu-empty').remove();
						$list = $('<div class="existing-parts-list"></div>').appendTo( $wrapper );
					}

					//No header options yet, so the picker's own defaults apply until
					//some are set and synced onto the row.
					$('<span class="part-menu-item existing-parts-item"></span>')
						.attr( 'data-id', id )
						.attr( 'data-page-builder', page_builder )
						.text( title )
						.appendTo( $list );
				});
			}

			//select existing
			$(document).on('click', '.existing-parts-item', function() {
				var $item 			= $(this);
				var $template_item 	= $item.closest('.template-item');
				var $part 			= $item.closest('.template-part');
				var part_type 		= $part.data('part-type');

				$template_item.find('input[name="' + part_type + '"]').val( $item.data('id') );

				//The slot now points at a different part, so it inherits that
				//part's own saved options rather than keeping the last one's.
				if ( part_type === 'header' ) {
					$part.find('input[name="header_sticky"]').val( $item.attr('data-header-sticky') || '0' );
					$part.find('input[name="header_transparent"]').val( $item.attr('data-header-transparent') || '0' );
				}

				$part.attr('data-part-active', 'active');
				$part.attr('data-page-builder', $item.data('page-builder'));

				//Setting a Global part changes what the other cards inherit.
				refresh_part_sub_labels();

				close_part_menus();

				save_notice();
			});

			//reset
			$(document).on('click', '.part-options .reset', function() {
				var $template_item 	= $(this).closest('.template-item');
				var $part 			= $(this).closest('.template-part');
				var part_type 		= $part.data('part-type');

				$template_item.find('input[name="' + part_type + '"]').val('');

				//Nothing assigned, so there is no part for these to be posted
				//against. Left set, they would be applied to whatever is picked next.
				if ( part_type === 'header' ) {
					$part.find('input.header-option').val('0');
				}

				$part.attr('data-part-active', 'inactive');

				//Clearing a Global part sends the other cards back to the theme default.
				refresh_part_sub_labels();

				close_part_menus();

				save_notice();
			});

			//select page builder
			$(document).on('click', '.part-options .select-page-builder', function() {
				part_menu_view( $(this).closest('.part-menu'), 'builder' );
			});

			//Both builders open in the same overlay. Elementor's editor is already
			//chrome-free; the block editor is stripped by sydney-canvas=1 on the URL,
			//which class-dashboard.php puts there.
			function open_editor_iframe( url ) {
				var $wrapper = $( '.sydney-elementor-iframe-wrapper' );

				$wrapper.find( '.sydney-elementor-iframe' )
					.one( 'load', function() {
						$wrapper.show().css( 'z-index', '9999' );
					} )
					.attr( 'src', url );
			}

			//Same-origin iframe, so the parent can read the editor's own dirty
			//flag: Elementor's saver, or the block editor's stores. Any failure
			//means the editor isn't booted or the API moved - never block the close.
			function editor_has_unsaved_changes() {
				try {
					var win = $( '.sydney-elementor-iframe' )[0].contentWindow;

					if ( win.elementor && win.elementor.saver ) {
						return win.elementor.saver.isEditorChanged();
					}

					if ( win.wp && win.wp.data && win.wp.data.select( 'core/editor' ) ) {
						if ( win.wp.data.select( 'core/editor' ).isEditedPostDirty() ) {
							return true;
						}

						//Core's own leave warning checks dirty entity records too,
						//which catches synced patterns edited inline.
						var core = win.wp.data.select( 'core' );

						return !! ( core && core.__experimentalGetDirtyEntityRecords && core.__experimentalGetDirtyEntityRecords().length );
					}
				} catch ( e ) {}

				return false;
			}

			//Bound once: the callbacks that open the overlay run many times per page.
			$(document).on('click', '.sydney-editor-close', function() {
				if ( editor_has_unsaved_changes() && ! window.confirm( window.sydney_dashboard.i18n.unsaved_editor_changes || '' ) ) {
					return false;
				}

				$( '.sydney-elementor-iframe-wrapper' ).hide().css( 'z-index', '0' );

				//Swap in a fresh iframe rather than keep or navigate the old one: a
				//discarded-but-dirty editor's own beforeunload would fire the
				//browser's Leave Site prompt the next time a part sets src on it.
				//Detaching skips beforeunload entirely.
				$( '.sydney-elementor-iframe' ).replaceWith( '<iframe class="sydney-elementor-iframe"></iframe>' );

				//Lets whatever opened the editor refresh what it shows of the post.
				$( document ).trigger( 'sydney-editor-closed' );

				return false;
			});

			//create new
			$(document).on('click', '.page-builder-wrapper .create-new', function() {

				var $template_item = $(this).closest('.template-item');
				var id 	= $template_item.data('id');
				var part 		= $(this ).parents('.template-part');
				var part_type 	= part.data('part-type');

				var page_builder = $(this).data('page-builder');

				//spinner
				$(this).append('<i class="dashicons dashicons-update-alt page-builder-spinner"></i>');

				//Read live, so an unsaved rename still names the new part.
				var template_name = $template_item.find('input[name="template_name"]').val() || '';

				$.post( window.sydney_dashboard.ajax_url, {
					action: 'insert_template_part_callback',
					key: id,
					part_type: part_type,
					page_builder: page_builder,
					template_name: template_name,
					//Always a fresh part: Create New stays available on a set slot so
					//it can be swapped without resetting first, and Edit is what
					//reopens the one already assigned.
					part_id: '',
					nonce: window.sydney_dashboard.nonce,
				}, function ( response ) {
					if( response.success ) {
						$template_item.find('input[name="' + part_type + '"]').val(response.data.id);

						//Brand new, so it carries no options of its own yet.
						if ( part_type === 'header' ) {
							part.find('input.header-option').val('0');
						}

						//Offer it everywhere straight away, rather than only after a
						//reload. The sub-labels read the name back out of the picker.
						add_part_to_pickers(response.data.id, response.data.title || '', page_builder);

						//A new Global part is something the other cards now inherit.
						refresh_part_sub_labels();

						open_editor_iframe( response.data.url );

						//Handle save notice
						save_notice();

						//set the page builder
						part.attr('data-page-builder', page_builder );

						//this part is active
						setTimeout(function() {
							part.attr('data-part-active', 'active');
							$('.page-builder-spinner').remove();
						}, 3000);
					}
				});

				return false;

			});

			//handle edit
			$(document).on('click', '.part-options .edit-part', function() {
				var part = $(this ).parents('.template-part');
				var part_type = part.data('part-type');
				//The spinner replaces the row's icon; the label stays untouched.
				var $icon    = $(this).children('svg');
				//Clone the Reset row's circular arrow: same icon set, so it keeps the
				//menu icons' box, color and baseline without any correction rules.
				var $spinner = part.find('.part-options .reset svg').first().clone().addClass('part-menu-spinner');

				var id = part.find('input[name="' + part_type + '"]').val();

				var page_builder = part.data('page-builder');

				if ( $spinner.length ) {
					$icon.hide().before( $spinner );
				}

				$.post( window.sydney_dashboard.ajax_url, {
					action: 'edit_template_part_callback',
					key: id,
					part_type: part_type,
					page_builder: page_builder,
					nonce: window.sydney_dashboard.nonce,
				}, function ( response ) {
					if( response.success ) {
						open_editor_iframe( response.data.url );
					}

					setTimeout(function() {
						$spinner.remove();
						$icon.show();
					}, 3000);
				});

			} );

			//Sub-label under each part title: what renders in that slot while nothing
			//is assigned there. Derived from the current DOM only, so every path that
			//sets or clears a part just calls this instead of patching labels itself.
			//CSS hides the sub-label while the part is set, so the text is kept warm
			//for the moment it is cleared again.
			function refresh_part_sub_labels() {
				var $builder = $('#template-builder');

				if ( !$builder.length ) {
					return;
				}

				var theme_default = $builder.attr('data-label-theme-default');
				var inherited     = $builder.attr('data-label-inherited');

				$builder.find('.template-item').each(function() {
					var is_global = $(this).attr('data-id') === 'global';

					$(this).find('.template-part').each(function() {
						var $part = $(this);
						var id    = $part.find('input.part-id').val();
						var name  = id ? part_name( $part, id ) : '';

						if ( name ) {
							//The slot's own value, so no inheritance arrow.
							$part.find('.part-sub-label').addClass('part-sub-label--assigned');
							$part.find('.part-sub-label-text').text( name );

							return;
						}

						//Only Global bottoms out at the theme's own output; every other
						//template falls through to Global whatever Global resolves to.
						$part.find('.part-sub-label').removeClass('part-sub-label--assigned');
						$part.find('.part-sub-label-text').text( is_global ? theme_default : inherited );
					});
				});
			}

			//Condition id -> label, read off the flat list the modal builds its
			//condition select from - PHP already concatenated the groups into it,
			//filter-injected ones included. Absent in the free version, which prints
			//no conditions script.
			function dc_condition_labels() {
				var map = {};

				if ( typeof window.sydneyDCConditions === 'undefined' ) {
					return map;
				}

				$.each(window.sydneyDCConditions, function(i, section) {
					//A section with no options is a condition in its own right - `all` is one.
					if ( !section.options || !section.options.length ) {
						map[ section.id ] = section.text;

						return;
					}

					$.each(section.options, function(k, option) {
						map[ option.id ] = option.text;
					});
				});

				return map;
			}

			//Whether an include narrows the others ("when" or "who") instead of adding
			//a place to them. Role ids are dynamic, so they go by prefix. Free prints
			//no modifier list, so there every include stays a place. Only Template
			//Builder cards narrow: the Coming Soon rules on this page keep every
			//include a place. A condition missing from the registry is skipped by
			//the engine, so it narrows nothing.
			function dc_is_modifier( condition, $scope ) {
				var ids = window.sydneyDCModifiers;

				if ( !ids || !$scope.closest('.template-item').length ) {
					return false;
				}

				condition = String( condition || '' );

				if ( typeof dc_condition_labels()[ condition ] === 'undefined' ) {
					return false;
				}

				return condition.indexOf('user_role_') === 0 || $.inArray( condition, ids ) !== -1;
			}

			//Mirrors sydney_display_conditions_modifier_is_blank(): a Date Range with
			//no bound, or with a bound that is not Y-m-dTH:i, narrows nothing.
			function dc_schedule_is_blank( start, end ) {
				var bounds = $.grep( [ start, end ], function( bound ) {
					return $.trim( String( bound || '' ) ) !== '';
				});

				if ( !bounds.length ) {
					return true;
				}

				return $.grep( bounds, function( bound ) {
					return !/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/.test( $.trim( String( bound ) ) );
				}).length > 0;
			}

			//Modifiers of one group answer the same question, so they read "or":
			//login state, capability and roles are one "who" group, every other
			//modifier is its own. Groups are joined with a comma.
			function dc_modifier_text( modifiers ) {
				var hint   = window.sydneyDCHint || {};
				var who    = window.sydneyDCWho || [];
				var order  = [];
				var groups = {};

				$.each( modifiers, function( i, item ) {
					var group = ( item.condition.indexOf('user_role_') === 0 || $.inArray( item.condition, who ) !== -1 ) ? 'who' : item.condition;

					if ( !groups[ group ] ) {
						groups[ group ] = [];
						order.push( group );
					}

					groups[ group ].push( item.name );
				});

				return $.map( order, function( group ) {
					return groups[ group ].join( ' ' + ( hint.or || 'or' ) + ' ' );
				}).join(', ');
			}

			//The sentence under the modal's rows, rebuilt from them: where the part
			//shows, what narrows that, and what is left out. Empty with no rows, or
			//without the strings Pro prints.
			function dc_modal_hint( $modal ) {
				var $hint = $modal.find('.sydney-display-conditions-modal-hint');
				var hint  = window.sydneyDCHint;

				if ( !$hint.length ) {
					return;
				}

				var targets   = [];
				var modifiers = [];
				var excludes  = [];

				//A bound left without a time is saved with the default one.
				var bound = function( $item, name, default_time ) {
					var date = $item.find('input[name="' + name + '"]').val() || '';
					var time = $item.find('input[name="' + name + '_time"]').val() || '';

					return date ? date + ' ' + ( time || default_time ) : '…';
				};

				$modal.find('.sydney-display-conditions-modal-content-list-item').not('.hidden').each(function() {
					var $item     = $(this);
					var condition = $item.find('select[name="condition"]').val();

					if ( !condition ) {
						return;
					}

					//A capability or language include with nothing picked never matches.
					if ( !$item.find('select[name="id"]').val() && $.inArray( condition, [ 'user-can', 'language' ] ) !== -1 && $item.find('select[name="type"]').val() !== 'exclude' ) {
						return;
					}

					var is_modifier = $item.find('select[name="type"]').val() !== 'exclude' && dc_is_modifier( condition, $modal );

					//The engine skips a template's Date Range include with no date set.
					if ( is_modifier && condition === 'schedule' && !$item.find('input[name="start"]').val() && !$item.find('input[name="end"]').val() ) {
						return;
					}

					var name = $.trim( $item.find('select[name="id"] option:selected').text() ) || $.trim( $item.find('select[name="condition"] option:selected').text() );

					if ( condition === 'schedule' ) {
						name += ' (' + bound( $item, 'start', '00:00' ) + ' – ' + bound( $item, 'end', '23:59' ) + ')';
					}

					if ( $item.find('select[name="type"]').val() === 'exclude' ) {
						excludes.push( name );
					} else if ( is_modifier ) {
						modifiers.push( { condition: condition, name: name } );
					} else {
						targets.push( name );
					}
				});

				if ( !hint || ( !targets.length && !modifiers.length && !excludes.length ) ) {
					$hint.text('');

					return;
				}

				var place = targets.length ? targets.join(', ') : hint.everywhere;
				var pattern;
				var args;

				//Excludes alone show nowhere on some consumers and everywhere else on
				//others, so they get the rule itself, not a place.
				if ( !targets.length && !modifiers.length ) {
					pattern = hint.exclude_only;
					args    = [];
				} else if ( modifiers.length && excludes.length ) {
					pattern = hint.shown_on_when_except;
					args    = [ place, dc_modifier_text( modifiers ), excludes.join(', ') ];
				} else if ( modifiers.length ) {
					pattern = hint.shown_on_when;
					args    = [ place, dc_modifier_text( modifiers ) ];
				} else if ( excludes.length ) {
					pattern = hint.shown_on_except;
					args    = [ place, excludes.join(', ') ];
				} else {
					pattern = hint.shown_on;
					args    = [ place ];
				}

				//One pass over %s and %1$s, so a placeholder inside a title stays literal.
				$hint.text( pattern.replace( /%(?:(\d)\$)?s/g, function( match, n ) {
					return args[ n ? n - 1 : 0 ];
				}) );
			}

			//What a card's display conditions add up to, in words: the places, what
			//narrows them, then what is left out.
			function refresh_applies_to() {
				var $builder = $('#template-builder');

				if ( !$builder.length ) {
					return;
				}

				var i18n    = window.sydney_dashboard.i18n;
				var generic = dc_condition_labels();

				$builder.find('.template-item').each(function() {
					var $card = $(this);
					var $line = $card.find('.template-applies').first();

					if ( !$line.length ) {
						return;
					}

					var is_global = $card.attr('data-id') === 'global';
					var value;

					if ( is_global ) {
						value = i18n.applies_global;
					} else {
						var $control = $card.find('.sydney-display-conditions-control').first();
						var labels    = ( $control.data('condition-settings') || {} ).labels || {};
						var hint      = window.sydneyDCHint || {};
						var targets   = [];
						var modifiers = [];
						var exclude   = [];
						var parsed    = [];

						try {
							parsed = JSON.parse( $card.find('.sydney-display-conditions-textarea').val() || '[]' );
						} catch ( e ) {
							parsed = [];
						}

						var bound = function( value ) {
							return value ? String( value ).replace( 'T', ' ' ) : '…';
						};

						$.each(parsed, function(i, rule) {
							if ( !rule || !rule.condition ) {
								return;
							}

							//A capability or language include with nothing picked never matches.
							if ( rule.type !== 'exclude' && $.inArray( rule.condition, [ 'user-can', 'language' ] ) !== -1 && ( !rule.id || !String( rule.id ).trim() ) ) {
								return;
							}

							var is_modifier = rule.type !== 'exclude' && dc_is_modifier( rule.condition, $control );

							//The engine skips a template's Date Range include with no usable bound.
							if ( is_modifier && rule.condition === 'schedule' && dc_schedule_is_blank( rule.start, rule.end ) ) {
								return;
							}

							var name = '';

							if ( rule.id ) {
								//Preferred over the server-rendered labels, so a condition added
								//since page load resolves to its object's name too.
								var $option = $control.find('select[name="id"] option[value="' + rule.id + '"]').first();

								name = $option.length ? $option.text() : ( labels[ rule.id ] || '' );
							}

							if ( !name ) {
								name = generic[ rule.condition ] || rule.condition;
							}

							//Date Range shows its bounds, so a rule that lost them reads differently.
							if ( rule.condition === 'schedule' ) {
								name += ' (' + bound( rule.start ) + ' – ' + bound( rule.end ) + ')';
							}

							if ( rule.type === 'exclude' ) {
								exclude.push( name );
							} else if ( is_modifier ) {
								modifiers.push( { condition: rule.condition, name: name } );
							} else {
								targets.push( name );
							}
						});

						if ( !targets.length && !modifiers.length && !exclude.length ) {
							value = i18n.applies_none;
						} else {
							var parts = [];

							//Modifiers on their own narrow the entire site.
							if ( targets.length ) {
								parts.push( targets.join(', ') );
							} else if ( modifiers.length ) {
								parts.push( hint.everywhere );
							}

							if ( modifiers.length ) {
								parts.push( hint.only_when.replace('%s', function() { return dc_modifier_text( modifiers ); }) );
							}

							if ( exclude.length ) {
								parts.push( i18n.applies_except.replace('%s', function() { return exclude.join(', '); }) );
							}

							value = parts.join(' · ');
						}
					}

					//Built with text nodes - these carry post and term titles.
					var $text = $line.find('.template-applies-text').empty();

					//Global's copy reads as a sentence on its own, so it drops the label.
					if ( !is_global ) {
						$text
							.append( $('<span class="template-applies-label"></span>').text( i18n.applies_label ) )
							.append( document.createTextNode(' ') );
					}

					$text.append( $('<span class="template-applies-value"></span>').text( value ) );
				});
			}

			//Rendered empty by PHP, so the first fill happens here.
			refresh_applies_to();

			//Name of the template assigned to a part. The row's own picker lists every
			//existing part, including the ones made in this session, so it is the
			//lookup table. Not resolving means the template is gone, and the caller
			//falls back to the inherited/default text.
			function part_name( $part, id ) {
				return $part.find('.existing-parts-item[data-id="' + id + '"]').first().text();
			}

			//save notice
			function save_notice() {
				//return if free
				var $container = $('.sydney-dashboard-container');
				if ( $container.data('theme') == 'sydney' ) {
					return;
				}

				$('#save-templates').removeClass('saved').prop('disabled', false);
				$('#discard-templates').prop('disabled', false);

				//Namespaced, so repeated calls (typing, for instance) replace the
				//handler instead of stacking a new one on every change.
				$(window).off('beforeunload.sydneyTemplates').on('beforeunload.sydneyTemplates', function() {
					if ( !$('#save-templates').hasClass('saved') ) {
						return window.sydney_dashboard.i18n.unsaved_changes;
					}
				});
			}

			//A template rename is an unsaved change too
			$(document).on('input', '#template-builder input[name="template_name"]', function() {
				save_notice();
			});

			//The display conditions modal writes to this hidden input and triggers change
			$(document).on('change', '#template-builder .sydney-display-conditions-textarea', function() {
				refresh_applies_to();
				save_notice();
			});


		//Display conditions
		$(document).on('sydney-display-conditions-select2-initalize', function (event, item) {
			var $item = $(item);
			var $control = $item.closest('.sydney-display-conditions-control');
			var $typeSelectWrap = $item.find('.sydney-display-conditions-select2-type');
			var $typeSelect = $typeSelectWrap.find('select');
			var $conditionSelectWrap = $item.find('.sydney-display-conditions-select2-condition');
			var $conditionSelect = $conditionSelectWrap.find('select');
			var $idSelectWrap = $item.find('.sydney-display-conditions-select2-id');
			var $idSelect = $idSelectWrap.find('select');
			var $scheduleWrap = $item.find('.sydney-display-conditions-schedule');
			$typeSelect.select2({
			  width: '100%',
			  minimumResultsForSearch: -1
			});
			$typeSelect.on('select2:select', function (event) {
			  $typeSelectWrap.attr('data-type', event.params.data.id);
			});
			$conditionSelect.select2({
			  width: '100%',
			  dropdownCssClass: 'sydney-dc-dropdown'
			});
			//Rebuilt on every condition change: a closed list - capabilities,
			//languages, post types, page templates - is browsable, so its picker
			//opens on click, and select2 only reads minimumInputLength at init.
			var initIdSelect = function () {
			  if ($idSelect.data('select2')) {
				$idSelect.select2('destroy');
			  }

			  $idSelect.select2({
				width: '100%',
				dropdownCssClass: 'sydney-dc-dropdown',
				placeholder: '',
				allowClear: true,
				minimumInputLength: $conditionSelect.find(':selected').data('browse') ? 0 : 1,
				ajax: {
				  url: window.sydney_dashboard.ajax_url,
				  dataType: 'json',
				  delay: 250,
				  cache: true,
				  data: function data(params) {
					return {
					  action: 'sydney_templates_display_conditions_select_ajax',
					  term: params.term,
					  nonce: window.sydney_dashboard.nonce,
					  source: $conditionSelect.val()
					};
				  },
				  processResults: function processResults(response, params) {

					if (response.success) {
					  return {
						results: response.data
					  };
					}

					return {};
				  }
				}
			  });
			};
			$conditionSelect.on('select2:select', function (event) {
			  var $element = $(event.params.data.element);

			  if ($element.data('ajax')) {
				$idSelectWrap.removeClass('hidden');
			  } else {
				$idSelectWrap.addClass('hidden');
			  }

			  //The only condition that carries its own fields instead of an object id.
			  if ($element.data('fields') === 'schedule') {
				$scheduleWrap.removeClass('hidden');
			  } else {
				$scheduleWrap.addClass('hidden').find('input').val('');
			  }

			  //Options left from the previous condition's search would otherwise
			  //stay in the select and come back as results.
			  $idSelect.val(null).trigger('change').empty();
			  initIdSelect();
			});
			var $conditionSelected = $conditionSelect.find(':selected');

			if ($conditionSelected.data('ajax')) {
			  $idSelectWrap.removeClass('hidden');
			}

			if ($conditionSelected.data('fields') === 'schedule') {
			  $scheduleWrap.removeClass('hidden');
			}

			initIdSelect();
		  });
		  $(document).on('click', '.sydney-display-conditions-modal-toggle', function (event) {
			event.preventDefault();
			var $button = $(this);
			var template = wp.template('sydney-display-conditions-template');
			var $control = $button.closest('.sydney-display-conditions-control');

			//The Edit link under the card title sits outside the control, so fall back
			//to the one belonging to its card.
			if (!$control.length) {
			  $control = $button.closest('.template-item').find('.sydney-display-conditions-control').first();
			}

			var $modal = $control.find('.sydney-display-conditions-modal');
		
			if (!$modal.data('initialized')) {
			  $control.append(template($control.data('condition-settings')));
			  var $items = $control.find('.sydney-display-conditions-modal-content-list-item').not('.hidden');
		
			  if ($items.length) {
				$items.each(function () {
				  $(document).trigger('sydney-display-conditions-select2-initalize', this);
				});
			  }
		
			  $modal = $control.find('.sydney-display-conditions-modal');
			  $modal.data('initialized', true);
			  $modal.addClass('open');
			} else {
			  $modal.toggleClass('open');
			}

			//The template is rendered once per control, so a rename after that would
			//leave the heading stale. Read live, with the rendered title as fallback.
			var $modalTitle = $modal.find('.sydney-display-conditions-modal-header h3');

			if ($modalTitle.length) {
			  var settings = $control.data('condition-settings') || {};
			  var $name = $control.closest('.template-item').find('input[name="template_name"]');

			  //A cleared name reads as the generic heading, not as the name the card
			  //was rendered with. Global has no name input, so it keeps its title.
			  $modalTitle.text($name.length ? ($name.val() || settings.default_title || '') : (settings.title || ''));
			}

			dc_modal_hint($modal);
		  });
		  $(document).on('click', '.sydney-display-conditions-modal', function (event) {
			var $modal = $(this);
		
			//Only the backdrop: cancelling every click that bubbles here would also
			//cancel a label focusing its input and the date fields' pickers.
			if ($(event.target).is($modal)) {
			  event.preventDefault();
			  $( '.sydney-display-conditions-modal' ).removeClass('open');
			}
		  });
		  $(document).on('click', '.sydney-display-conditions-modal-add', function (event) {
			event.preventDefault();
			var $button = $(this);
			var $control = $button.closest('.sydney-display-conditions-control');
			var $modal = $control.find('.sydney-display-conditions-modal');
			var $list = $modal.find('.sydney-display-conditions-modal-content-list');
			var $item = $modal.find('.sydney-display-conditions-modal-content-list-item').first().clone();
			$item.removeClass('hidden');
			$list.append($item);
			$(document).trigger('sydney-display-conditions-select2-initalize', $item);
			dc_modal_hint($modal);
		  });
		  $(document).on('click', '.sydney-display-conditions-modal-remove', function (event) {
			event.preventDefault();
			var $item = $(this).closest('.sydney-display-conditions-modal-content-list-item');
			var $modal = $item.closest('.sydney-display-conditions-modal');
			$item.remove();
			dc_modal_hint($modal);
		  });
		  //Every row edit - type, condition, object, dates - reaches here as a change.
		  $(document).on('change', '.sydney-display-conditions-modal select, .sydney-display-conditions-modal input', function () {
			dc_modal_hint($(this).closest('.sydney-display-conditions-modal'));
		  });
		  //Clearing a date removes that bound, so its time goes with it: a saved bound's
		  //prefilled time would otherwise block the save as a time with no date. A
		  //half-typed date reports badInput and keeps its time.
		  $(document).on('input change', '.sydney-display-conditions-schedule input[type="date"]', function () {
			if (!this.value && !(this.validity && this.validity.badInput)) {
			  $(this).siblings('input[type="time"]').val('');
			}
		  });
		  $(document).on('click', '.sydney-display-conditions-modal-save', function (event) {
			event.preventDefault();
			var data = [];
			var $button = $(this);
			var $control = $button.closest('.sydney-display-conditions-control');
			var $modal = $control.find('.sydney-display-conditions-modal');
			var $textarea = $control.find('.sydney-display-conditions-textarea');
			var $items = $modal.find('.sydney-display-conditions-modal-content-list-item').not('.hidden');
			var $invalid = null;

			//A date with no time covers the whole day: a start opens at 00:00, an end
			//closes at 23:59. A bound that cannot be saved - a field the browser could
			//not read, or a time with no date - comes back as { bad: input }.
			var scheduleBound = function ($item, name, defaultTime) {
			  var $date = $item.find('input[name="' + name + '"]');
			  var $time = $item.find('input[name="' + name + '_time"]');
			  var date = $date.val() || '';
			  var time = $time.val() || '';
			  var $unreadable = $date.add($time).filter(function () {
				return this.validity && this.validity.badInput;
			  });

			  if ($unreadable.length) {
				return { bad: $unreadable.first() };
			  }

			  if (!date && time) {
				return { bad: $date };
			  }

			  var value = date ? date + 'T' + (time || defaultTime) : '';

			  if (value && !/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/.test(value)) {
			    return { bad: $date };
			  }

			  return { value: value };
			};

			$modal.find('.sydney-display-conditions-schedule input').removeAttr('required aria-invalid');
			$items.each(function () {
			  var $item = $(this);
			  var condition = $item.find('select[name="condition"]').val();
			  var rule = {
				type: $item.find('select[name="type"]').val(),
				condition: condition
			  };

			  //Date Range carries its own bounds instead of an object id.
			  if (condition === 'schedule') {
				var start = scheduleBound($item, 'start', '00:00');
				var end = scheduleBound($item, 'end', '23:59');

				//The server drops a row with no usable bound, so it never leaves the modal.
				if (start.bad || end.bad || (!start.value && !end.value)) {
				  if (!$invalid) {
					$invalid = start.bad || end.bad || $item.find('input[name="start"]');
				  }

				  return;
				}

				rule.start = start.value;
				rule.end = end.value;
			  } else {
				rule.id = $item.find('select[name="id"]').val();
			  }

			  data.push(rule);
			});

			//The Save link is also a modal toggle, whose handler already closed it.
			if ($invalid) {
			  $modal.addClass('open');
			  $invalid.attr({ required: 'required', 'aria-invalid': 'true' });
			  $invalid[0].reportValidity();

			  return;
			}

			$textarea.val(JSON.stringify(data)).trigger('change');
		});

		//Coming Soon settings section. The Create page popover is the Template
		//Builder's part menu, opened on its builder choice. The handlers below are
		//bound on the section and stop propagation, so the Template Builder's own
		//document-level handlers for the same classes never see these clicks.
		var $coming_soon = $('#sydney-coming-soon');

		if ( $coming_soon.length ) {

			var cs_i18n           = window.sydney_dashboard.i18n;
			var cs_editor_opened  = false; //an editor opened from this section is open
			var cs_dialog_trigger = null;  //control focus goes back to when a dialog closes

			var cs_post = function( data ) {
				return $.post( window.sydney_dashboard.ajax_url, $.extend( { nonce: window.sydney_dashboard.nonce }, data ) );
			};

			var cs_error_message = function( response ) {
				return ( response && response.data && response.data.message ) ? response.data.message : cs_i18n.failed_message;
			};

			//One feedback line per row, shown only while it has something to say.
			var cs_feedback = function( $line, message ) {
				$line.text( message || '' ).toggleClass( 'bt-d-none', ! message );
			};

			//The three dropdowns in the controls row: Edit page's menu, Mode and
			//Advanced. They are part menus too, so the Template Builder's
			//close_part_menus() and its outside-click handler shut them along with
			//the design menu: one open at a time.
			var cs_close_dropdowns = function() {
				$coming_soon.find('.sydney-coming-soon-dropdown-toggle').attr('aria-expanded', 'false');
				close_part_menus();
			};

			$coming_soon.on('click', '.sydney-coming-soon-dropdown-toggle', function(e) {
				var $toggle  = $(this);
				var $menu    = $toggle.siblings('.sydney-coming-soon-dropdown');
				var was_open = $menu.hasClass('open');

				e.preventDefault();
				e.stopPropagation();

				cs_close_dropdowns();

				if ( ! was_open ) {
					$menu.addClass('open');
					$toggle.attr('aria-expanded', 'true');
				}
			});

			//The part menus' own outside-click handler closes the menu; this puts
			//its toggle's aria-expanded back.
			$(document).on('click.sydneyComingSoonDropdown', function(e) {
				if ( ! $(e.target).closest('.part-menu').length ) {
					$coming_soon.find('.sydney-coming-soon-dropdown-toggle').attr('aria-expanded', 'false');
				}
			});

			$coming_soon.on('keydown', function(e) {
				var $open = $coming_soon.find('.sydney-coming-soon-dropdown.open');

				if ( e.key === 'Escape' && $open.length ) {
					cs_close_dropdowns();
					$open.siblings('.sydney-coming-soon-dropdown-toggle').trigger('focus');
				}
			});

			//Coming Soon and Maintenance wait for a page while the mode is off, so
			//Mode stays shut until there is one. The tooltip sits on the wrapper: a
			//disabled button gets no hover.
			var cs_refresh_mode_locks = function() {
				var locked = $coming_soon.attr('data-has-page') !== '1' && $coming_soon.attr('data-mode') === 'off';

				$coming_soon.find('.sydney-coming-soon-mode-toggle').prop('disabled', locked);

				$coming_soon.find('.sydney-coming-soon-mode-control')
					.toggleClass('sydney-dashboard-pro-tooltip', locked)
					.attr('data-tooltip-message', locked ? cs_i18n.cs_page_needed : null);
			};

			//The line beside the controls. Its text for each state is printed on it.
			var cs_render_summary = function() {
				var $summary = $coming_soon.find('.sydney-coming-soon-summary');
				var locked   = $coming_soon.attr('data-has-page') !== '1' && $coming_soon.attr('data-mode') === 'off';

				$summary.text( $summary.attr('data-summary-' + ( locked ? 'none' : $coming_soon.attr('data-mode') )) );
			};

			var cs_render_mode = function( mode ) {
				var $options = $coming_soon.find('.sydney-coming-soon-mode-option');

				$coming_soon.attr('data-mode', mode);

				$options.attr('aria-checked', 'false');
				$coming_soon.find('.sydney-coming-soon-mode-label').text(
					$options.filter('[data-mode="' + mode + '"]').attr('aria-checked', 'true').find('.sydney-coming-soon-mode-option-label').text()
				);
			};

			//The admin-bar badge, updated in place from the saved mode.
			var cs_badge = function( label ) {
				var $node = $('#wp-admin-bar-sydney-site-mode');

				$node.children('.ab-item').text( label || '' );
				$node.toggleClass('hidden', ! label);
			};

			var cs_render_page = function( page, page_missing ) {
				var has_page = !! ( page && page.id );

				$coming_soon.attr('data-has-page', has_page ? '1' : '0');

				$coming_soon.find('.sydney-coming-soon-page-details').toggleClass('bt-d-none', ! has_page);
				$coming_soon.find('.sydney-coming-soon-page-picker').toggleClass('bt-d-none', has_page);

				if ( has_page ) {
					$coming_soon.find('.sydney-coming-soon-edit').attr('data-edit-url', page.edit_url);
					$coming_soon.find('.sydney-coming-soon-preview').attr('href', page.preview_url);
				}

				$coming_soon.find('.sydney-coming-soon-page-missing').toggleClass('bt-d-none', ! page_missing);
			};

			//The dashboard's spinner on the Create page button while a page is made
			//and its editor loads. Edit page waits behind it until the editor shows.
			var cs_page_busy = function( busy ) {
				var $toggle  = $coming_soon.find('.sydney-coming-soon-page-toggle');
				var has_page = $coming_soon.attr('data-has-page') === '1';

				$toggle.toggleClass('sydney-ajax-progress', busy);

				if ( busy ) {
					$toggle.html('<i class="dashicons dashicons-update-alt"></i>' + cs_i18n.loading);
				} else {
					$toggle.text( cs_i18n.cs_create_page );
				}

				$coming_soon.find('.sydney-coming-soon-page-picker').toggleClass('bt-d-none', ! busy && has_page);
				$coming_soon.find('.sydney-coming-soon-page-details').toggleClass('bt-d-none', busy || ! has_page);
			};

			//The same spinner on Edit page while Change design rewrites the page.
			var cs_change_busy = function( busy ) {
				var $edit = $coming_soon.find('.sydney-coming-soon-edit');

				$edit.toggleClass('sydney-ajax-progress loading', busy);

				if ( busy ) {
					$edit.html('<i class="dashicons dashicons-update-alt"></i>' + cs_i18n.loading);
				} else {
					$edit.text( cs_i18n.cs_edit_page );
				}
			};

			//Everything the section shows comes from the state the server returns.
			var cs_apply = function( state ) {
				if ( ! state ) {
					return;
				}

				cs_render_mode( state.mode );
				cs_render_page( state.page, state.page_missing );
				cs_badge( state.label );
				cs_refresh_mode_locks();
				cs_render_summary();
			};

			//Site mode, saved on click like the AI Abilities radios. The toggle only
			//shows a mode the server has stored, so a refused change leaves it as is.
			$coming_soon.on('click', '.sydney-coming-soon-mode-option', function() {
				var $toggle   = $coming_soon.find('.sydney-coming-soon-mode-toggle');
				var $feedback = $coming_soon.find('.sydney-coming-soon-mode-feedback');
				var mode      = $(this).attr('data-mode');

				cs_close_dropdowns();
				$toggle.trigger('focus');

				if ( mode === $coming_soon.attr('data-mode') ) {
					return;
				}

				$toggle.prop('disabled', true);
				cs_feedback( $feedback, '' );

				cs_post({
					action: 'sydney_coming_soon_save',
					mode: mode
				}).done(function( response ) {
					if ( response && response.success ) {
						cs_apply( response.data );
					} else {
						cs_feedback( $feedback, cs_error_message( response ) );
					}
				}).fail(function() {
					cs_feedback( $feedback, cs_i18n.failed_message );
				}).always(function() {
					$toggle.prop('disabled', false);
					cs_refresh_mode_locks();
				});
			});

			//Preview and the locked Pro options open a new tab and leave the menu behind.
			$coming_soon.on('click', '.sydney-coming-soon-preview, .sydney-coming-soon-advanced.is-locked', function() {
				cs_close_dropdowns();
			});

			//Create page opens the part menu, one menu open at a time. With a single
			//builder (no Elementor) there is nothing to choose, so it opens on the designs.
			//Change design opens the same menu to overwrite the page that is set.
			$coming_soon.on('click', '.sydney-coming-soon-page-toggle, .sydney-coming-soon-change', function(e) {
				e.preventDefault();

				var $menu     = $coming_soon.find('.sydney-coming-soon-menu');
				var $builders = $menu.find('.sydney-coming-soon-builder');
				var was_open  = $menu.hasClass('open');

				cs_close_dropdowns();
				close_part_menus();

				if ( ! was_open ) {
					$menu.addClass('open').attr('data-replace', $(this).hasClass('sydney-coming-soon-change') ? '1' : '0');

					if ( $builders.length === 1 ) {
						$menu.attr('data-builder', $builders.attr('data-builder'));
						part_menu_view( $menu, 'designs' );
					} else {
						part_menu_view( $menu, 'builder' );
					}
				}
			});

			//The builder is kept on the menu until a design is picked.
			$coming_soon.on('click', '.sydney-coming-soon-builder', function(e) {
				e.stopPropagation();

				var $menu = $(this).closest('.sydney-coming-soon-menu');

				$menu.attr('data-builder', $(this).attr('data-builder'));
				part_menu_view( $menu, 'designs' );
			});

			//The designs panel steps back to the builders, not to the top level.
			$coming_soon.on('click', '.sydney-coming-soon-designs-back', function(e) {
				e.stopPropagation();

				part_menu_view( $(this).closest('.sydney-coming-soon-menu'), 'builder' );
			});

			//A design creates the private page, or overwrites the one that is set,
			//and opens it in the editor overlay.
			var cs_use_design = function( builder, design, replace ) {
				var $feedback = $coming_soon.find('.sydney-coming-soon-page-feedback');
				var busy      = replace ? cs_change_busy : cs_page_busy;

				cs_feedback( $feedback, '' );
				busy( true );

				cs_post({
					action: 'sydney_coming_soon_create_page',
					builder: builder,
					design: design,
					replace: replace ? 1 : 0
				}).done(function( response ) {
					if ( ! response || ! response.success ) {
						busy( false );
						cs_feedback( $feedback, cs_error_message( response ) );
						return;
					}

					cs_apply( response.data );

					if ( response.data.page && response.data.page.edit_url ) {
						//cs_apply relabelled the button: the spinner goes back on
						//until the overlay shows, which waits for the editor to load.
						busy( true );
						$('.sydney-elementor-iframe').one('load', function() {
							busy( false );
						});

						cs_editor_opened = true;
						open_editor_iframe( response.data.page.edit_url );
					}
				}).fail(function() {
					busy( false );
					cs_feedback( $feedback, cs_i18n.failed_message );
				});
			};

			//Locked designs are plain links to the upgrade page. Overwriting the
			//page that is set waits for the user to confirm it.
			$coming_soon.on('click', 'button.sydney-coming-soon-design', function(e) {
				e.stopPropagation();

				var $menu   = $(this).closest('.sydney-coming-soon-menu');
				var builder = $menu.attr('data-builder');
				var design  = $(this).attr('data-design');

				close_part_menus();

				if ( $menu.attr('data-replace') !== '1' ) {
					cs_use_design( builder, design, false );
					return;
				}

				template_confirm({
					title:         cs_i18n.cs_replace_title,
					message:       cs_i18n.cs_replace_message,
					confirm_label: cs_i18n.cs_replace_button,
					trigger:       $coming_soon.find('.sydney-coming-soon-page-details .sydney-coming-soon-dropdown-toggle')[0]
				}, function() {
					cs_use_design( builder, design, true );
				});
			});

			//Edit shows the dashboard's spinner until the overlay shows, which waits
			//for the editor to load.
			$coming_soon.on('click', '.sydney-coming-soon-edit', function(e) {
				e.preventDefault();

				var $edit = $(this);
				var url   = $edit.attr('data-edit-url');
				var label = $edit.text();

				if ( url ) {
					$edit.addClass('sydney-ajax-progress loading').html('<i class="dashicons dashicons-update-alt"></i>' + cs_i18n.loading);
					$('.sydney-elementor-iframe').one('load', function() {
						$edit.removeClass('sydney-ajax-progress loading').text( label );
					});

					cs_editor_opened = true;
					open_editor_iframe( url );
				}
			});

			//The page may have been renamed or published in the editor, so the
			//row is read back from the server rather than kept as it was.
			$(document).on('sydney-editor-closed', function() {
				if ( ! cs_editor_opened ) {
					return;
				}

				cs_editor_opened = false;

				//A save with no fields changes nothing and returns the current state.
				cs_post({ action: 'sydney_coming_soon_save' }).done(function( response ) {
					if ( response && response.success ) {
						cs_apply( response.data );
					}
				});
			});

			//Pro's Advanced options. Free renders them as upgrade links with no
			//data-dialog, and prints none of the markup below, so this is inert there.
			var cs_close_dialog = function( dialog ) {
				if ( ! dialog ) {
					return;
				}

				if ( typeof dialog.close === 'function' && dialog.open ) {
					dialog.close();
				} else {
					dialog.removeAttribute('open');
				}

				if ( cs_dialog_trigger ) {
					$(cs_dialog_trigger).trigger('focus');
					cs_dialog_trigger = null;
				}
			};

			$coming_soon.on('click', '.sydney-coming-soon-advanced[data-dialog]', function(e) {
				var key = $(this).attr('data-dialog');

				e.preventDefault();
				cs_close_dropdowns();

				//Include / exclude opens the display conditions modal of the control
				//Pro prints in this section.
				if ( key === 'conditions' ) {
					$coming_soon.find('.sydney-coming-soon-conditions .sydney-display-conditions-modal-toggle').first().trigger('click');

					return;
				}

				var dialog = document.getElementById( 'sydney-coming-soon-' + key + '-dialog' );

				if ( ! dialog ) {
					return;
				}

				//The item sits in a menu that is now shut, so focus goes back to its toggle.
				cs_dialog_trigger = $coming_soon.find('.sydney-coming-soon-advanced-toggle')[0];

				if ( typeof dialog.showModal === 'function' ) {
					dialog.showModal();
				} else {
					dialog.setAttribute('open', '');
				}
			});

			$coming_soon.on('click', '.sydney-coming-soon-dialog .sydney-confirm-dialog-cancel', function() {
				cs_close_dialog( $(this).closest('dialog')[0] );
			});

			//A click outside the card landed on the backdrop, so treat it as a dismissal.
			$coming_soon.on('click', '.sydney-coming-soon-dialog', function(e) {
				if ( is_backdrop_click(this, e) ) {
					cs_close_dialog( this );
				}
			});

			//The display conditions modal writes the rules here and triggers change.
			$coming_soon.on('change', '.sydney-coming-soon-conditions .sydney-display-conditions-textarea', function() {
				var $feedback = $coming_soon.find('.sydney-coming-soon-advanced-feedback');

				cs_feedback( $feedback, '' );

				cs_post({
					action: 'sydney_coming_soon_save_conditions',
					conditions: $(this).val()
				}).done(function( response ) {
					if ( ! response || ! response.success ) {
						cs_feedback( $feedback, cs_error_message( response ) );
					}
				}).fail(function() {
					cs_feedback( $feedback, cs_i18n.failed_message );
				});
			});

			//Private link: the link is shown once, right after it is generated.
			$coming_soon.on('click', '.sydney-coming-soon-link-regenerate', function() {
				var $dialog   = $(this).closest('dialog');
				var $button   = $(this);
				var $feedback = $dialog.find('.sydney-coming-soon-dialog-feedback');

				$button.prop('disabled', true);
				cs_feedback( $feedback, '' );

				cs_post({
					action: 'sydney_coming_soon_private_link',
					expiry_days: $dialog.find('select[name="expiry_days"]').val()
				}).done(function( response ) {
					if ( response && response.success ) {
						$dialog.find('.sydney-coming-soon-link-field').val( response.data.url );
						$dialog.find('.sydney-coming-soon-link-new').removeClass('bt-d-none');
						$dialog.find('.sydney-coming-soon-link-status').text( response.data.status );
						$dialog.find('.sydney-coming-soon-link-copy').text( cs_i18n.cs_copy );
					} else {
						cs_feedback( $feedback, cs_error_message( response ) );
					}
				}).fail(function() {
					cs_feedback( $feedback, cs_i18n.failed_message );
				}).always(function() {
					$button.prop('disabled', false);
				});
			});

			$coming_soon.on('click', '.sydney-coming-soon-link-copy', function() {
				var $button = $(this);
				var $field  = $button.closest('dialog').find('.sydney-coming-soon-link-field');
				var done    = function() {
					$button.text( cs_i18n.cs_copied );
				};

				if ( navigator.clipboard && navigator.clipboard.writeText ) {
					navigator.clipboard.writeText( $field.val() ).then( done );
				} else {
					$field[0].select();
					document.execCommand('copy');
					done();
				}
			});

			//IP allowlist: the saved list comes back normalized, and lines that are
			//not an IP or a CIDR range are reported instead of saved.
			$coming_soon.on('click', '.sydney-coming-soon-ips-save', function() {
				var $dialog   = $(this).closest('dialog');
				var $button   = $(this);
				var $feedback = $dialog.find('.sydney-coming-soon-dialog-feedback');

				$button.prop('disabled', true);
				cs_feedback( $feedback, '' );

				cs_post({
					action: 'sydney_coming_soon_ips',
					ips: $dialog.find('textarea[name="ips"]').val()
				}).done(function( response ) {
					if ( response && response.success ) {
						$dialog.find('textarea[name="ips"]').val( response.data.ips.join('\n') );

						if ( response.data.message ) {
							cs_feedback( $feedback, response.data.message );
						} else {
							cs_close_dialog( $dialog[0] );
						}
					} else {
						cs_feedback( $feedback, cs_error_message( response ) );
					}
				}).fail(function() {
					cs_feedback( $feedback, cs_i18n.failed_message );
				}).always(function() {
					$button.prop('disabled', false);
				});
			});
		}

		// Tabs Navigation
		const tabs = $( '.sydney-dashboard-tabs-nav' );
		if( tabs.length ) {

			// Slides the shared underline under the active link.
			const moveTabsIndicator = function( nav ) {
				const
					list   = nav.querySelector( 'ul' ),
					active = nav.querySelector( '.sydney-dashboard-tabs-nav-item.active .sydney-dashboard-tabs-nav-link' );

				if( ! list || ! active ) {
					nav.classList.remove( 'sydney-dashboard-tabs-nav-indicator-ready' );
					return;
				}

				const
					listRect = list.getBoundingClientRect(),
					linkRect = active.getBoundingClientRect();

				// Hidden panels measure zero - wait for the resize that layout brings.
				if( ! linkRect.width ) {
					return;
				}

				list.style.setProperty( '--sydney-dashboard-tabs-indicator-top', ( linkRect.bottom - listRect.top ) + 'px' );
				list.style.setProperty( '--sydney-dashboard-tabs-indicator-offset', ( linkRect.left - listRect.left ) + 'px' );
				list.style.setProperty( '--sydney-dashboard-tabs-indicator-width', linkRect.width + 'px' );

				if( nav.classList.contains( 'sydney-dashboard-tabs-nav-indicator-ready' ) ) {
					return;
				}

				// Enable the transition a frame later so the first placement doesn't slide in.
				window.requestAnimationFrame( function(){
					nav.classList.add( 'sydney-dashboard-tabs-nav-indicator-ready' );
				} );
			};

			// Publishes the height the wrapped tab rows add, so the tab cards grow their top spacing and divider by it.
			const publishTabsNavGrowth = function( nav ) {
				const container = nav.closest( '.sydney-dashboard-container' );

				if( nav.getAttribute( 'data-tab-wrapper-id' ) !== 'main' || ! container ) {
					return;
				}

				const bottoms = Array.prototype.map.call( nav.querySelectorAll( '.sydney-dashboard-tabs-nav-item' ), function( item ){
					return item.getBoundingClientRect().bottom;
				} );

				if( ! bottoms.length ) {
					return;
				}

				const growth = ( Math.max.apply( null, bottoms ) - Math.min.apply( null, bottoms ) ) + 'px';

				// Writing an unchanged value still invalidates style, so skip it.
				if( container.style.getPropertyValue( '--sydney-dashboard-tabs-nav-growth' ) !== growth ) {
					container.style.setProperty( '--sydney-dashboard-tabs-nav-growth', growth );
				}
			};

			// Moves the admin submenu highlight to the item of a tab switched without a reload.
			// Mirrors Sydney_Dashboard::highlight_tab_submenu_item(): a tab with no item of its own highlights Theme Dashboard.
			const highlightAdminSubmenuItem = function( tab ) {
				const submenu = document.querySelector( '#toplevel_page_sydney-dashboard .wp-submenu' );

				if( ! submenu ) {
					return;
				}

				let target   = null,
					fallback = null;

				Array.prototype.forEach.call( submenu.querySelectorAll( 'li > a' ), function( link ){
					const url = new URL( link.href );

					if( url.searchParams.get( 'page' ) !== 'sydney-dashboard' ) {
						return;
					}

					if( ! target && url.searchParams.get( 'tab' ) === tab ) {
						target = link;
					} else if( ! fallback && ! url.searchParams.has( 'tab' ) ) {
						fallback = link;
					}
				} );

				target = target || fallback;

				if( ! target ) {
					return;
				}

				// Only core's highlight state changes, so classes like wp-first-item stay.
				Array.prototype.forEach.call( submenu.querySelectorAll( 'li, a' ), function( el ){
					el.classList.remove( 'current' );
					el.removeAttribute( 'aria-current' );
				} );

				target.classList.add( 'current' );
				target.parentElement.classList.add( 'current' );
				target.setAttribute( 'aria-current', 'page' );
			};

			tabs.each(function(){
				const tabWrapperId = $( this ).data( 'tab-wrapper-id' );
				const nav          = this;

				publishTabsNavGrowth( nav );
				moveTabsIndicator( nav );

				const navList = nav.querySelector( 'ul' );

				if( navList && window.ResizeObserver ) {
					new window.ResizeObserver( function(){
						publishTabsNavGrowth( nav );
						moveTabsIndicator( nav );
					} ).observe( navList );
				}

				$( this ).find( '.sydney-dashboard-tabs-nav-link' ).on( 'click', function(e){
					e.preventDefault();

					const
						tabsNavLink  = $( this ).closest( '.sydney-dashboard-tabs-nav' ).find( '.sydney-dashboard-tabs-nav-link' ),
						to           = $( this ).data( 'tab-to' );

					// Tab Nav Item
					tabsNavLink.each( function(){
						$( this ).closest( '.sydney-dashboard-tabs-nav-item' ).removeClass( 'active' );
					});

					$( this ).closest( '.sydney-dashboard-tabs-nav-item' ).addClass( 'active' );

					moveTabsIndicator( nav );

					// Tab Content
					const tabContentWrapper = $( '.sydney-dashboard-tab-content-wrapper[data-tab-wrapper-id="'+ tabWrapperId +'"]' );
					tabContentWrapper.find( '> .sydney-dashboard-tab-content' ).removeClass( 'active' );
					tabContentWrapper.find( '> .sydney-dashboard-tab-content[data-tab-content-id="'+ to +'"]' ).addClass( 'active' );

					// Keep the URL on the visible tab, so a reload or a copied link lands back here.
					if( tabWrapperId === 'main' && window.history.replaceState ) {
						const url = new URL( window.location.href );

						url.searchParams.set( 'tab', to );
						window.history.replaceState( null, '', url.toString() );
					}

					// Keep the admin submenu on the visible tab, as a full load of its URL would.
					if( tabWrapperId === 'main' ) {
						highlightAdminSubmenuItem( to );
					}

					// Recalculate sticky
					if( to === 'home' ) {
						$( document.body ).trigger( 'sticky_kit:recalc' );
					}
				} );
			});

		}

		// License button
		var $license = $('.sydney-license-button');

		if ($license.length) {

			$license.on('click', function (e) {

				var $button = $(this);

				if ($button.data('type') === 'activate') {
					$button.html('<i class="dashicons dashicons-update-alt"></i>' + window.sydney_dashboard.i18n.activating);
				} else {
					$button.html('<i class="dashicons dashicons-update-alt"></i>' + window.sydney_dashboard.i18n.deactivating);
				}

			});

		}

		// Install plugin
		var $plugin = $('.sydney-dashboard-plugin-ajax-button');

		if ($plugin.length) {

			$plugin.on('click', function (e) {

				e.preventDefault();

				var $button = $(this);
				var href = $button.attr('href');
				var slug = $button.data('slug');
				var type = $button.data('type');
				var path = $button.data('path');
				var caption = $button.html();

				$button.addClass('sydney-ajax-progress');
				$button.parent().siblings('.sydney-dashboard-hero-warning').remove();

				if (type === 'install') {
					$button.html('<i class="dashicons dashicons-update-alt"></i>' + window.sydney_dashboard.i18n.installing);
				} else if (type === 'activate') {
					$button.html('<i class="dashicons dashicons-update-alt"></i>' + window.sydney_dashboard.i18n.activating);
				} else if (type === 'deactivate') {
					$button.html('<i class="dashicons dashicons-update-alt"></i>' + window.sydney_dashboard.i18n.deactivating);
				}

				$.post(window.sydney_dashboard.ajax_url, {
					action: 'sydney_plugin',
					nonce: window.sydney_dashboard.nonce,
					slug: slug,
					type: type,
					path: path,
				}, function (response) {

					if (response.success) {
						if( $button.hasClass( 'sydney-ajax-success-redirect' ) ) {
							setTimeout(function () {
								$button.html(window.sydney_dashboard.i18n.redirecting);

								setTimeout(function () {
									window.location = href;
								}, 1000);
							}, 500);

							return false;
						}
						if( type === 'install' ) {
							$button
								.html( window.sydney_dashboard.i18n.deactivate )
								.removeClass( 'sydney-dashboard-link-info' )
								.addClass( 'sydney-dashboard-link-danger' )
								.removeClass( 'loading' )
								.data( 'type', 'deactivate' );
						} else if( type === 'deactivate' ) {
							$button
								.html( window.sydney_dashboard.i18n.activate )
								.removeClass( 'sydney-dashboard-link-danger' )
								.addClass( 'sydney-dashboard-link-success' )
								.removeClass( 'loading' )
								.data( 'type', 'activate' );
						} else {
							$button
								.html( window.sydney_dashboard.i18n.deactivate )
								.removeClass( 'sydney-dashboard-link-success' )
								.addClass( 'sydney-dashboard-link-danger' )
								.removeClass( 'loading' )
								.data( 'type', 'deactivate' );
						}

						$button.removeClass( 'sydney-ajax-progress' );

					} else if (response.data) {

						$button.html(caption);
						$button.parent().after('<div class="sydney-dashboard-hero-warning">' + response.data + '</div>');

					} else {

						$button.html(caption);
						$button.parent().after('<div class="sydney-dashboard-hero-warning">' + window.sydney_dashboard.i18n.failed_message + '</div>');

					}

				}).fail(function (xhr, textStatus, e) {

					$button.html(caption);
					$button.parent().after('<div class="sydney-dashboard-hero-warning">' + window.sydney_dashboard.i18n.failed_message + '</div>');

				});

			});

		}

		// Activate Module
		const $activationModuleButton = $('.sydney-dashboard-module-activation');

		if ( $activationModuleButton.length ) {
			$activationModuleButton.on('click', function (e) {
				e.preventDefault();
				const 
					$this          = $( this ),
					moduleId 	   = $this.data( 'module-id' ),
					activate   	   = $this.data( 'module-activate' ) ? true : false,
					redirectUrl	   = $this.data( 'module-redirect' ),
					loadingMessage = activate ? window.sydney_dashboard.i18n.activating : window.sydney_dashboard.i18n.deactivating;

				$this
					.html( '<i class="dashicons dashicons-update-alt"></i>' + loadingMessage )
					.removeClass( 'sydney-dashboard-link-success' )
					.addClass( 'loading' );

				$.post( window.sydney_dashboard.ajax_url, {
					action: 'sydney_module_activation_handler',
					nonce: window.sydney_dashboard.nonce,
					module: moduleId,
					activate: activate
				}, function ( response ) {
					if( response.success ) {

						if( activate ) {
							$this
								.html( window.sydney_dashboard.i18n.deactivate )
								.removeClass( 'sydney-dashboard-link-success' )
								.addClass( 'sydney-dashboard-link-danger' )
								.removeClass( 'loading' )
								.data( 'module-activate', false );

							$this
								.parent()
								.find( '.sydney-dashboard-customize-link' )
								.removeClass( 'bt-d-none' );

							if( redirectUrl ) {
								window.location = redirectUrl;
							}
						} else {
							$this
								.html( window.sydney_dashboard.i18n.activate )
								.removeClass( 'sydney-dashboard-link-danger' )
								.addClass( 'sydney-dashboard-link-success' )
								.removeClass( 'loading' )
								.data( 'module-activate', true );

							$this
								.parent()
								.find( '.sydney-dashboard-customize-link' )
								.addClass( 'bt-d-none' );

							if( redirectUrl ) {
								window.location.reload();
							}								
						}
					}
				});
			});
		}

		// Activate All Modules
		const $activationAllModulesButton = $('.sydney-dashboard-module-activation-all');

		if ( $activationAllModulesButton.length ) {
			$activationAllModulesButton.on( 'click', function(e){
				e.preventDefault();

				const 
					$this          = $( this ),
					activate   	   = $this.data( 'module-activate' ) ? true : false,
					loadingMessage = activate ? window.sydney_dashboard.i18n.activating : window.sydney_dashboard.i18n.deactivating;

				$this
					.html( loadingMessage )
					.addClass( 'loading' );

					$.post( window.sydney_dashboard.ajax_url, {
						action: 'sydney_module_activation_all_handler',
						nonce: window.sydney_dashboard.nonce,
						activate: activate
					}, function ( response ) {
						if( response.success ) {
							window.location.reload();
						}
					});
			} );
		}

		// Sticky Sidebar
		$( '.sydney-dashboard-sticky-wrapper' ).stick_in_parent({
			offset_top: 54
		});

		// Notifications Sidebar
		const $notificationsSidebar = $( '.sydney-dashboard-notifications-sidebar' );
		if( $notificationsSidebar.length ) {
		
			// Open/Toggle Sidebar
			$( '.sydney-dashboard-theme-notifications' ).on( 'click', function(e){
				e.preventDefault();

				const latestNotificationDate = $notificationsSidebar.find( '.sydney-dashboard-notification:first-child .sydney-dashboard-notification-date' ).data( 'raw-date' );

				$notificationsSidebar.toggleClass( 'opened' );

				if( ! $( this ).hasClass( 'read' ) ) {
					$.post( window.sydney_dashboard.ajax_url, {
						action: 'sydney_notifications_read',
						latest_notification_date: latestNotificationDate,
						nonce: window.sydney_dashboard.nonce,
					}, function ( response ) {
						if( response.success ) {
							setTimeout(function(){
								$( '.sydney-dashboard-theme-notifications' ).addClass( 'read' );
							}, 2000);
						}
					});
				}
			} );

			$( window ).on( 'scroll', function(){
				if( window.pageYOffset > 60 ) {
					$notificationsSidebar.addClass( 'scrolled' );
				} else {
					$notificationsSidebar.removeClass( 'scrolled' );
				}
			} );

			// Close Sidebar
			$( '.sydney-dashboard-notifications-sidebar-close' ).on( 'click', function(e){
				e.preventDefault();

				$notificationsSidebar.addClass( 'closing' );
				setTimeout(function(){
					$notificationsSidebar.removeClass( 'opened' );
					$notificationsSidebar.removeClass( 'closing' );
				}, 300);
			} );

		}

		// Option Switcher (for usage tracking toggle)
		var $optionSwitcher = $('.sydney-dashboard-option-switcher');

		if ($optionSwitcher.length) {
			$optionSwitcher.on('click', function (e) {
				e.preventDefault();

				const 
					$this          = $( this ),
					optionId 	   = $this.data( 'option-id' ),
					activate   	   = $this.data( 'option-activate' ) ? true : false,
					loadingMessage = activate ? window.sydney_dashboard.i18n.activating : window.sydney_dashboard.i18n.deactivating;

				$this
					.html( loadingMessage )
					.removeClass( 'sydney-dashboard-link-success' )
					.addClass( 'loading' );

				$.post( window.sydney_dashboard.ajax_url, {
					action: 'sydney_option_switcher_handler',
					nonce: window.sydney_dashboard.nonce,
					optionId: optionId,
					activate: activate
				}, function ( response ) {
					if( response.success ) {

						if( activate ) {
							$this
								.html( window.sydney_dashboard.i18n.deactivate )
								.removeClass( 'sydney-dashboard-link-success' )
								.addClass( 'sydney-dashboard-link-danger' )
								.removeClass( 'loading' )
								.data( 'option-activate', false );

						} else {
							$this
								.html( window.sydney_dashboard.i18n.activate )
								.removeClass( 'sydney-dashboard-link-danger' )
								.addClass( 'sydney-dashboard-link-success' )
								.removeClass( 'loading' )
								.data( 'option-activate', true );
						}

					} else {
						$this
							.html( window.sydney_dashboard.i18n.error )
							.removeClass( 'loading' );
					}
				});

			});
		}

		// Setup Checklist — collapse/expand a section from its header. The
		// state is kept for the browser tab's session, keyed by section.
		const checklistStorageKey = function (category) {
			return 'sydneySetupChecklist:' + category;
		};

		const setChecklistSectionCollapsed = function ($section, collapsed) {
			$section.toggleClass('is-collapsed', collapsed);
			$section.find('.sydney-setup-checklist-category-toggle').attr('aria-expanded', collapsed ? 'false' : 'true');
		};

		$(document).on('click', '.sydney-setup-checklist-category-header', function () {
			const $section  = $(this).closest('.sydney-setup-checklist-category');
			const collapsed = !$section.hasClass('is-collapsed');

			setChecklistSectionCollapsed($section, collapsed);

			try {
				window.sessionStorage.setItem(checklistStorageKey($section.data('category')), JSON.stringify({
					isCollapsed: collapsed,
					isComplete: $section.hasClass('is-complete')
				}));
			} catch (err) {
				// Storage unavailable: the state lasts until the page reloads.
			}
		});

		// Restore each section's stored state. A section whose completion
		// changed since it was stored drops the entry, so the server's
		// collapsed-when-complete default wins.
		$('.sydney-setup-checklist-category').each(function () {
			const $section = $(this);
			const key      = checklistStorageKey($section.data('category'));
			let stored     = null;

			try {
				stored = JSON.parse(window.sessionStorage.getItem(key));
			} catch (err) {
				return;
			}

			if (!stored) {
				return;
			}

			if (stored.isComplete !== $section.hasClass('is-complete')) {
				try {
					window.sessionStorage.removeItem(key);
				} catch (err) {
					// Nothing to clean up without storage.
				}
				return;
			}

			setChecklistSectionCollapsed($section, !!stored.isCollapsed);
		});

		// Once-per-page-load ping that flips the "checklist actually used"
		// flag on the server.
		let checklistMarkedUsed = false;
		const markChecklistUsed = function () {
			if (checklistMarkedUsed) {
				return;
			}
			checklistMarkedUsed = true;
			$.post(window.sydney_dashboard.ajax_url, {
				action: 'sydney_setup_checklist_mark_used',
				nonce:  window.sydney_dashboard.nonce
			});
		};

		// Any action inside a checklist row (Customize, Set Up Menu, Install
		// WPForms, ...) and any plugin install from a promo card counts as
		// engagement.
		$(document).on('click', '.sydney-setup-checklist-item-actions a, .sydney-setup-checklist-promo .sydney-dashboard-plugin-ajax-button', function () {
			markChecklistUsed();
		});

	});

})(jQuery);

/* Sydney Pro upgrade from a license key (Settings tab card + progress popup). */
(function ($) {
	$(function () {
		var $card    = $('.sydney-pro-upgrade');
		var $overlay = $('.sydney-pro-upgrade-modal-overlay');

		if (!$card.length || !$overlay.length) {
			return;
		}

		// Fixed positioning and stacking must not depend on the card's containers.
		$overlay.appendTo(document.body);

		var $prompt   = $card.find('.sydney-pro-upgrade-prompt');
		var $reveal   = $card.find('.sydney-pro-upgrade-reveal');
		var $panel    = $card.find('.sydney-pro-upgrade-form');
		var $form     = $panel.find('form');
		var $key      = $panel.find('#sydney-pro-upgrade-key');
		var $button   = $panel.find('.sydney-pro-upgrade-start');
		var $cancel   = $panel.find('.sydney-pro-upgrade-cancel');
		var $error    = $panel.find('.sydney-pro-upgrade-error');
		var $modal    = $overlay.find('.sydney-pro-upgrade-modal');
		var $runLabel = $overlay.find('.sydney-pro-upgrade-modal__running-label');
		var $counter  = $overlay.find('.sydney-pro-upgrade-modal__counter');
		var $errorSub = $overlay.find('.sydney-pro-upgrade-modal__error-sub');
		var $message  = $overlay.find('.sydney-pro-upgrade-modal__message');
		var i18n      = window.sydney_dashboard.i18n;
		// The key check runs on the button; the popup covers what follows it.
		var steps     = [i18n.upgrade_step_install, i18n.upgrade_step_switch];
		var failures  = [i18n.upgrade_failed_install, i18n.upgrade_failed_switch];
		// Each state names the dialog after the heading it shows.
		var labels    = {
			running: 'sydney-pro-upgrade-modal-running-label',
			success: 'sydney-pro-upgrade-modal-title',
			error:   'sydney-pro-upgrade-modal-error-label'
		};
		var redirect  = '';
		var busy      = false;
		var running   = false;

		function showForm() {
			$prompt.attr('hidden', true);
			$panel.removeAttr('hidden');
			$key.trigger('focus');
		}

		function hideForm() {
			$panel.attr('hidden', true);
			$prompt.removeAttr('hidden');
			$key.val('');
			$error.attr('hidden', true).text('');
			$reveal.trigger('focus');
		}

		// The form stays locked from the key check until the popup closes.
		function setBusy(on) {
			busy = on;
			$button.prop('disabled', on);
			$cancel.prop('disabled', on);
			$key.prop('disabled', on);
		}

		// A failed key check looks like Sydney Pro's own license form: the same
		// popup markup as license.js, styled by license.css.
		function keyError(msg) {
			var $notice = $(
				'<div class="athemes-modal-overlay">' +
					'<div class="athemes-modal athemes-modal--error" role="dialog" aria-modal="true">' +
						'<div class="athemes-modal__icon" aria-hidden="true"></div>' +
						'<div class="athemes-modal__message"></div>' +
						'<div class="athemes-modal__actions">' +
							'<button type="button" class="button button-primary athemes-modal__ok"></button>' +
						'</div>' +
					'</div>' +
				'</div>'
			);

			// Server messages keep only <a> tags (wp_kses in respond()).
			$notice.find('.athemes-modal__message').html(msg || i18n.failed_message);
			$notice.find('.athemes-modal__ok').html(i18n.upgrade_ok);

			// The key stays in the field, ready to correct.
			function close() {
				$(document).off('keydown.sydneyProUpgradeKey');
				$notice.remove();
				$key.trigger('focus').trigger('select');
			}

			$notice.on('click', function (event) {
				if (event.target === $notice[0] || $(event.target).closest('.athemes-modal__ok').length) {
					close();
				}
			});

			$(document).on('keydown.sydneyProUpgradeKey', function (event) {
				if (event.key === 'Escape') {
					close();
				}
			});

			$notice.appendTo(document.body);
			$notice.find('.athemes-modal__ok').trigger('focus');
		}

		// The state class decides which of the three panels shows. Focus moves
		// to the shown panel's main button, or to the dialog itself while
		// nothing can be pressed.
		function setState(state) {
			$modal.removeClass('is-running is-success is-error').addClass('is-' + state).attr('aria-labelledby', labels[state]);
			running = (state === 'running');

			var $primary = $modal.find('.sydney-pro-upgrade-modal__' + state + ' .button-primary');
			($primary.length ? $primary : $modal).trigger('focus');
		}

		// Running is one line: the current step plus "Step N of 2".
		function setPhase(index) {
			$runLabel.html(steps[index] + '…');
			$counter.html(i18n.upgrade_step_of.replace('%1$s', index + 1).replace('%2$s', steps.length));
		}

		function closeModal() {
			$overlay.attr('hidden', true);
			setBusy(false);
			$key.trigger('focus');
		}

		function succeed(url) {
			redirect = url;
			setState('success');
		}

		function fail(index, msg) {
			$errorSub.html(failures[index] || failures[0]);
			// Server messages keep only <a> tags (wp_kses in respond()).
			$message.html(msg || i18n.failed_message);
			setState('error');
		}

		function request(action, data) {
			return $.post(window.sydney_dashboard.ajax_url, $.extend({
				action: action,
				nonce: window.sydney_dashboard.nonce
			}, data));
		}

		// The step's own message. A reply that is not the step's JSON (an empty
		// or HTML body with HTTP 200) means the server stopped part-way.
		function message(response) {
			if (!response || typeof response !== 'object') {
				return i18n.upgrade_server_stopped;
			}

			return response.data && response.data.message ? response.data.message : '';
		}

		// A request that got no JSON answer. 0: the browser could not reach the
		// site. 400: logged out (admin-ajax has no handler for logged-out users).
		// 403: the dashboard nonce expired. Anything else (500, a timeout page,
		// unparsable output) means the server stopped during the step.
		function transportMessage(xhr) {
			var status = xhr ? xhr.status : 0;

			if (status === 0) {
				return i18n.upgrade_offline;
			}

			if (status === 400 || status === 403) {
				return i18n.upgrade_session_expired;
			}

			return i18n.upgrade_server_stopped;
		}

		// install -> switch. Safe to re-run after a failure: the server skips the
		// download when a usable Sydney Pro is already on disk.
		function install() {
			$message.empty();
			$overlay.removeAttr('hidden');
			setState('running');
			setPhase(0);

			request('sydney_pro_upgrade_install').done(function (r1) {
				if (!r1 || !r1.success) { return fail(0, message(r1)); }
				setPhase(1);
				request('sydney_pro_upgrade_switch').done(function (r2) {
					if (!r2 || !r2.success) { return fail(1, message(r2)); }
					succeed(r2.data.redirect);
				}).fail(function (xhr) { fail(1, transportMessage(xhr)); });
			}).fail(function (xhr) { fail(0, transportMessage(xhr)); });
		}

		$reveal.on('click', showForm);
		$cancel.on('click', hideForm);

		// Submit covers the button and Enter in the key field. The key check runs
		// on the button with its spinner, like Sydney Pro's Activate.
		$form.on('submit', function (event) {
			event.preventDefault();

			if (busy) {
				return;
			}

			var key = $.trim($key.val());

			if (!key) {
				$error.html(i18n.enter_license_key).removeAttr('hidden');
				$key.trigger('focus');
				return;
			}

			$error.attr('hidden', true).text('');
			setBusy(true);
			$button.addClass('athemes-license-loading');

			function rejected(msg) {
				$button.removeClass('athemes-license-loading');
				setBusy(false);
				keyError(msg);
			}

			request('sydney_pro_upgrade_activate', { license_key: key }).done(function (response) {
				if (!response || !response.success) {
					return rejected(message(response));
				}

				$button.removeClass('athemes-license-loading');
				install();
			}).fail(function (xhr) {
				rejected(transportMessage(xhr));
			});
		});

		// While the Starter Sites link installs its plugin, leaving the page
		// would abandon that request, so OK, Esc and the overlay wait for it.
		function installingPlugin() {
			return $overlay.find('.sydney-pro-upgrade-modal__link.is-installing').length > 0;
		}

		// Success: OK moves on to the (now Pro) dashboard.
		$overlay.on('click', '.sydney-pro-upgrade-modal__ok', function () {
			if (installingPlugin()) {
				return;
			}

			if (redirect) {
				window.location.href = redirect;
			} else {
				window.location.reload();
			}
		});

		// Try again never resends the key: it is already active on this site.
		$overlay.on('click', '.sydney-pro-upgrade-modal__retry', function () {
			install();
		});
		$overlay.on('click', '.sydney-pro-upgrade-modal__close', closeModal);

		// Starter Sites link: install and activate the plugin before opening the
		// wizard. Only rendered with --needs-plugin when the plugin is not active.
		$overlay.on('click', '.sydney-pro-upgrade-modal__link--needs-plugin', function (event) {
			event.preventDefault();

			var $link = $(this);

			if ($link.hasClass('is-installing')) {
				return;
			}

			var href = $link.attr('href');
			var $err = $link.find('.sydney-pro-upgrade-modal__link-error');

			$err.removeClass('is-visible').text('');
			$link.addClass('is-installing');

			function linkFail() {
				$link.removeClass('is-installing');
				$err.html(i18n.failed_message).addClass('is-visible');
			}

			$.post(window.sydney_dashboard.ajax_url, {
				action: 'sydney_plugin',
				nonce: window.sydney_dashboard.nonce,
				slug: $link.data('slug'),
				type: 'install',
				path: $link.data('path')
			}).done(function (response) {
				if (response && response.success) {
					window.location.href = href;
				} else {
					linkFail();
				}
			}).fail(linkFail);
		});

		// Overlay click and Esc close the popup only once it has stopped running.
		$overlay.on('click', function (event) {
			if (event.target === $overlay[0] && !running && !installingPlugin()) {
				if (redirect) { window.location.href = redirect; } else { closeModal(); }
			}
		});

		$(document).on('keydown.sydneyProUpgrade', function (event) {
			if (event.key === 'Escape' && !$overlay.attr('hidden') && !running && !installingPlugin()) {
				if (redirect) { window.location.href = redirect; } else { closeModal(); }
			}
		});
	});
})(jQuery);
