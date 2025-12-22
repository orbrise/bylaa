'use strict';

yalwa.phone_verification = (function(pub) {
	
	pub = pub || {};

	let checking_number;
	let touchpoint;
	
	pub.init = function() {
		jQuery('body')
			.on('click', '.js-pv_send_code', send_code)
			.on('click', '.js-close_phone_verify_promo', close_promo)
			.on('enterdown', '.js-phone_verification_phone_number', function() {
			jQuery('.js-pv_send_code').trigger('click');
		});
	};
	
	function send_code_response(response) {
		if (response.success) {
			yalwa.basics.hide(jQuery('.js-phone_verification_error').text(''));
			if (response.skip_verification) {
				successful_solution(response);
				return;
			}
			
			init_second_dialog(response.typeID, response.referenceID);
			yalwa.basics.set_cookie('mpaf_phone_verified', 1, yalwa.basics.ONE_HOUR);
		} else {
			if (yalwa.basics.get_routing() === 'settings') {
				yalwa.basics.show(jQuery('.js-phone_entry[data-number="'+checking_number+'"] .js-phone_verification_error').html(response.error));
			} else {
				yalwa.basics.show(jQuery('.js-phone_verification_error').html(response.error));
			}
			
		}
	}
	
	function send_request(data) {
		let touchpoint_localscope = null;
		switch(yalwa.basics.get_routing()) {
			case 'settings':
				touchpoint_localscope = 'settings';
				break;
			case 'vap':
				touchpoint_localscope = 'vap';
				break;
			case 'PAF':
			case 'paf':
			case 'PAF_create_new':
				touchpoint_localscope = 'paf';
				break;
		}
		data.touchpoint = touchpoint ? touchpoint : (yalwa.v.generic_pv ? yalwa.v.generic_pv : touchpoint_localscope);
		return pub.request(data);
	}
	
	pub.set_touchpoint = function(value) {
		touchpoint = value;
	};
	
	pub.request = function(data) {
		return jQuery.ajax({
			url: yalwa.v.chp_url ? (yalwa.v.chp_url + 'api/ajax/phone_verify/') : '/api/ajax/phone_verify/',
			data: data,
			type: 'post',
			dataType: 'json'
		});
	}
	
	function verify() {
		yalwa.basics.hide(jQuery('.js-phone_verification_solution_error:visible'));
		let data = {
			referenceID: jQuery('.js-phone_verification_popup:visible').data('referenceid'),
			solution: jQuery('.js-phone_verification_solution:visible').val()
		};
		if (jQuery.inArray(yalwa.v.pv_purpose, ['account_verification', 'inactivity', 'checkout']) >= 0) {
			data.userID = yalwa.v.userID;
			data.cid = yalwa.v.countryID;
			data.pv_csrf = yalwa.v.pv_csrf;
		}
		send_request(data).done(function(response) {
			if (response.success) {
				successful_solution(response);
				return;
			}
			
			yalwa.basics.show(jQuery('.js-phone_verification_solution_error').text(response.error));
			
			if (response.clear_field) {
				jQuery('.js-phone_verification_solution').val('');
			}
		});
	}
	
	function init_second_dialog(typeID, referenceID) {
		yalwa.mobile.check_for_detach();
		jQuery('.js-phone_verification_popup')
			.data('referenceid', referenceID)
			.trigger('plp_show');
		const $fi = jQuery('.js-fill_in');
		$fi.text($fi.data('text_' + typeID));
		jQuery('.js-phone_verification_solution').on('enterdown', () => {
			jQuery('.js-phone_verification_solution_submit').trigger('click');
		});
		jQuery('.js-phone_verification_solution_submit').off('click').on('click', verify);
	}
	
	function send_code() {
		yalwa.basics.hide(jQuery('.js-phone_verification_error:visible'));
		const $this = jQuery(this);
		let data;
		if ($this.data('number')) {
			checking_number = $this.data('number');
			data = {
				number: $this.data('number'),
				phone_number: $this.data('display')
			};
		} else {
			data = {
				phone_number: jQuery('.js-phone_verification_phone_number:visible').val(),
				calling_codeID: jQuery('.js-phone_verification_calling_codeID:visible').val()
			};
		}
		
		if (jQuery.inArray(yalwa.v.pv_purpose, ['account_verification', 'inactivity', 'checkout']) >= 0) {
			data.userID = yalwa.v.userID;
			data.countryID = yalwa.v.countryID;
			data.pv_csrf = yalwa.v.pv_csrf;
		}
		
		send_request(data).done(send_code_response);
	}
	
	function successful_solution(response) {
		yalwa.basics.show(jQuery('.js-phone_verification_solution_success').text(response.message));
		yalwa.basics.show(jQuery('.js-phone_verification_success'));
		
		jQuery('.js-pv_send_code').remove();
		jQuery('.js-phone_verified_promo').remove();
		jQuery('.js-activate_phone,.js-phone_verification_submit,.js-page_activate_calling_codeID')
			.attr('disabled', true)
			.attr('readonly', true);
		jQuery('.js-activate_phone').data('valid', true);
		
		window.setTimeout(function() {
			const $popup = jQuery('.js-phone_verification_popup');
			$popup.trigger('plp_hide');
			if (yalwa.v.ua_phone_verification_needed) {
				yalwa.v.ua_phone_verification_needed = null;
				$popup.remove();
				jQuery(document).trigger('ua_phone_verification_successful');
			} else {
				jQuery(document).trigger('phone_verification_successful');
			}
		}, 3000);
		
	}
	
	function close_promo() {
		if (yalwa.v.abort_continue_url) {
			yalwa.basics.navigate(yalwa.v.abort_continue_url);
		} else {
			if (yalwa.basics.get_routing() === 'start' || yalwa.v.ua_phone_verification_needed) {
				yalwa.basics.hide(jQuery('.js-phone_verified_promo'));
				jQuery('.js-phone_verified_promo').remove();
				jQuery('.js-phone_verification_popup').remove();
			} else {
				yalwa.basics.navigate(yalwa.v.chp_url);
			}
		}
	}
	
	return pub;
	
}(yalwa.phone_verification));

yalwa.phone_verification.init();