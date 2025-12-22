'use strict';

self.received_pushes = [];
self.offline_cache = null;
self.is_pwa = null;
self.countryID = null;
self.country_list_tdls = ['com', 'es', 'co.kr', 'mu', 'co.nz'];
caches.open('offline').then((cache) => {
	self.offline_cache = cache;
});

self.addEventListener('fetch', on_fetch);
self.addEventListener('install', on_install);
self.addEventListener('activate', on_activate);
self.addEventListener('message', on_message);

if (sentry_include()) {
	sentry_init();
}

function on_fetch(event) {
	let request = event.request;
	if (event.request.mode === 'navigate') {
		
		let config = {};
		if (typeof(Headers) === 'function' && self.is_pwa) { // careful: UC browser doesn't seem to support this
			let myHeader = new Headers(event.request.headers);
			if (self.is_pwa) {
				myHeader.append('ISPWA', self.is_pwa ? self.is_pwa : "");
			}
			config.headers = myHeader;
		}
		
		if(navigator && navigator.onLine !== false) {
			event.respondWith(
				fetch(request, config).catch(function(error) {
					sentry_log(error);
					return getVarFromDB('v','countryID').then(countryID => {
						self.countryID = countryID;
						return get_offline_page('network_error_page');
					});
				})
			);
		} else {
			event.respondWith(
				fetch(request, config).catch(function() {
					return get_offline_page('offline_page');
				})
			);
		}
	}
}

function on_install(event) {
	self.skipWaiting(); //Important activate updated serviceworker immediately
	event.waitUntil(check_offline_page(['offline_page', 'network_error_page']));
	createDB();
	if (location.port) {
		fetch(new Request('/api/ajax/pn_tracker/', {method: 'POST', body: object_to_form({action: 'install', ua: navigator.userAgent}), cache: 'no-cache'}));
	}
}

function on_activate(event) {
	// First, be sure that all clients are under control
	event.waitUntil(self.clients.claim().then(call_countryID));
	if (location.port) {
		fetch(new Request('/api/ajax/pn_tracker/', {method: 'POST', body: object_to_form({action: 'activate', ua: navigator.userAgent}), cache: 'no-cache'}));
	}
}

function get_offline_page(page) {
	return self.offline_cache ? self.offline_cache.match('/api/ajax/general/?action=' + page) : Promise.resolve();
}

function check_offline_page(pages) {
	for(let page of pages) {
		get_offline_page(page).then((r) => {
			if (!r) {
				cache_offline_page(page);
			}
		});
	}
}

function storage_estimate_wrapper() {
	if ('storage' in navigator && 'estimate' in navigator.storage) {
		// We've got the real thing! Return its response.
		return navigator.storage.estimate();
	} else if ('webkitTemporaryStorage' in navigator &&
		'queryUsageAndQuota' in navigator.webkitTemporaryStorage) {
		// Return a promise-based wrapper that will follow the expected interface.
		return new Promise(function(resolve, reject) {
			navigator.webkitTemporaryStorage.queryUsageAndQuota(
				function(usage, quota) {
					resolve({usage: usage, quota: quota});
				},
				reject
			);
		});
	} else {
		// both APIs are unsupported try to store
		return Promise.resolve({usage: 0, quota: 1});
	}
}

function cache_offline_page(page) {
	storage_estimate_wrapper().then(storage=>{
		if(storage.usage < storage.quota) {
			var offlineRequest = new Request('/api/ajax/general/?action=' + page);
			fetch(offlineRequest).then(function(response) {
				if(self.offline_cache) {
					return self.offline_cache.put(offlineRequest, response);
				}
			}).catch((error) => {
				sentry_log(error);
			});
		} else {
			// sentry_log('storage quota exceeded: usage: ' +  storage.usage + ', quota: ' + storage.quota);
		}
	});
}

let webpush = (function(pub) {
	
	pub = {};
	
	pub.init = function() {
		self.addEventListener('push', webpush.on_push);
		self.addEventListener('notificationclick', webpush.on_notification_click);
	};
	
	pub.track_received = function(p) {
		track({
			device_typeID: p.device_typeID,
			typeID: p.type_id,
			action: 'received',
			ua: navigator.userAgent,
			fp: p.fingerprintID,
			endpointID: p.endpointID,
			variationID: p.variationID,
			anond: p.anond
		});
	};
	
	pub.track_clicked = function(p) {
		track({
			device_typeID: p.device_typeID,
			typeID: p.type_id,
			action: 'clicked',
			ua: navigator.userAgent,
			fp: p.fingerprintID,
			endpointID: p.endpointID,
			variationID: p.variationID,
			anond: p.anond
		});
	};
	
	pub.on_push = function(event) {
		if (!self.Notification || self.Notification.permission !== 'granted') {
			return;
		}
		if (!event.data || !event.data.json) {
			return;
		}
		let push_details = event.data.json();
		let is_mc = is_mc_push(push_details);
		let tag = generate_tag(push_details);
		return event.waitUntil(
			self.registration.getNotifications({tag: tag}).then((notifications_same_tag) => {
				notify_focused_clients(is_mc);
				return show_notification(push_details, notifications_same_tag);
			})
		);
	};
	
	function generate_tag(push) {
		if (is_mc_push(push)) {
			let grouping = push.grouping || push.title;
			return push.type_id + '_' + grouping;
		} else {
			return push.type_id;
		}
	}
	
	// https://developers.google.com/web/fundamentals/push-notifications/notification-behaviour
	function show_notification(push_most_recent, notifications_same_tag) {
		if (!push_most_recent.body && !push_most_recent.image) {
			return;
		}
		let options = {
			data: push_most_recent,
		};
		let merged_body = null;
		let tag = generate_tag(push_most_recent);
		if (is_mc_push(push_most_recent)) {
			options.renotify = true;
			if (notifications_same_tag && notifications_same_tag.length) {
				let last = notifications_same_tag[notifications_same_tag.length-1];
				merged_body = last.body + "\n" + push_most_recent.body;
			}
		}
		
		let l = self.received_pushes.length;
		const max_store = 100;
		if(l > max_store) {
			self.received_pushes = self.received_pushes.slice(l - max_store, l);
		}
		self.received_pushes.push({
			'title': push_most_recent.title,
			'message': push_most_recent.body,
			'type_id': push_most_recent.type_id,
			'additionalData': {
				'unix': Math.round((new Date()).getTime() / 1000),
				'image': push_most_recent.icon || null,
				'url': push_most_recent.url,
				'url_mobile': push_most_recent.url_mobile || null,
				'alt_message': push_most_recent.alt_message || null,
				'alt_title': push_most_recent.alt_title || null,
				'variationID': push_most_recent.variationID || null,
				'userID': push_most_recent.userID || null,
				'endpointID': push_most_recent.endpointID || null
			}
		});
		
		if (push_most_recent.type_id) {
			webpush.track_received(push_most_recent);
		}
		let actions = [];
		if (push_most_recent.action_label_1 && push_most_recent.action_key_1) {
			actions.push({
				action: push_most_recent.action_key_1,
				title: push_most_recent.action_label_1
			});
		}
		if (push_most_recent.action_label_2 && push_most_recent.action_key_2) {
			actions.push({
				action: push_most_recent.action_key_2,
				title: push_most_recent.action_label_2
			});
		}
		
		options.body = merged_body || push_most_recent.body || '';
		options.actions = actions;
		options.tag = tag;
		if (push_most_recent.icon) {
			options.icon = push_most_recent.icon;
		}
		if (push_most_recent.image) {
			options.image = push_most_recent.image;
		}
		if (push_most_recent.badge) {
			options.badge = push_most_recent.badge;
		}
		return self.registration.showNotification(push_most_recent.title, options);
	}
	
	pub.on_notification_click = function(event) {
		event.notification.close();
		if (!self.Notification || self.Notification.permission !== 'granted') {
			return;
		}
		if (!event || !event.notification || !event.notification.data) {
			return;
		}
		// tracking in our own DB
		if (event.notification.data.type_id) {
			webpush.track_clicked(event.notification.data);
		}
		
		let is_mc = is_mc_push(event.notification.data);
		return event.waitUntil(clients.matchAll({
			type: 'window'
		}).then((clientList) => {
			let client;
			for (let i = 0; i < clientList.length; i++) {
				client = clientList[i];
				if (is_mc) {
					if (url_is_mc(client.url) && 'focus' in client) {
						break;
					}
				} else {
					// take first
					break;
				}
			}
			if (client && 'focus' in client) {
				client.focus().then(() => {
					client.postMessage({
						action: 'push_notification_click',
						new_tab: false,
						info: JSON.stringify(event.notification.data)
					});
				}, () => {
					if (clients.openWindow) {
						open_new_tab(event.notification.data);
					}
				});
			} else if (clients.openWindow) {
				open_new_tab(event.notification.data);
			}
		}, () => {
			if (clients.openWindow) {
				open_new_tab(event.notification.data);
			}
		}));
	};
	
	function open_new_tab(push_data) {
		clients.openWindow(push_data.url).then(function (client) {
			if (client) {
				client.postMessage({
					action: 'push_notification_click',
					new_tab: true,
					info: JSON.stringify(push_data)
				});
				if ('focus' in client) {
					client.focus();
				}
			}
		});
	}
	
	function is_mc_push(push) {
		switch(push.type_id) {
			case 1: // mc simple (not used anymore)
			case 2: // mc detailed
			case 17: // mc dol
				return true;
		}
		return false;
	}
	
	function notify_focused_clients(is_mc) {
		clients.matchAll({
			type: 'window'
		}).then((clientList) => {
			for (let i = 0; i < clientList.length; i++) {
				let client = clientList[i];
				if ('focus' in client && client.visibilityState === 'visible') {
					if (is_mc && client.url.indexOf('show=inbox') > 0) {
						client.postMessage({
							action: 'mc_poll'
						});
					} else {
						client.postMessage({
							action: 'new_push_received'
						});
					}
				}
			}
		});
	}
	
	function track(data) {
		fetch(new Request('/api/ajax/pn_tracker/', {method: 'POST', body: object_to_form(data), cache: 'no-cache'}));
	}
	
	return pub;
	
}());
webpush.init();

function object_to_form(object) {
	const fd = new FormData();
	Object.keys(object).forEach(key => fd.append(key, object[key]));
	return fd;
}

function url_is_mc(url) {
	return url.indexOf('show=inbox');
}

function on_message(event) {
	if(event.data.countryID) {
		self.countryID = event.data.countryID;
		putDB(self.countryID, 'countryID');
	}
	if(event.data.offline_cache_version) {
		getVarFromDB('v','offline_cache_version').then(current_offline_cache_version => {
			let offline_cache_version = event.data.offline_cache_version;
			let key = 'offline_cache_version';

			if(current_offline_cache_version < offline_cache_version) {
				let offline_pages = ['offline_page','network_error_page'];
				offline_pages.forEach(offline_page => {
					cache_offline_page(offline_page);
				});
				putDB(offline_cache_version, key);
			} else if (undefined === current_offline_cache_version) {
				//no data in DB
				putDB(offline_cache_version, key);
			}
		});
	}
	if (event.data.is_pwa) {
		self.is_pwa = event.data.is_pwa.value;
	}
	if (typeof(event.data) === 'string') {
		switch(event.data) {
			case 'get_new_pushes':
				event.ports[0].postMessage(JSON.stringify(self.received_pushes));
				self.received_pushes = [];
				break;
			case 'trigger_countryID_change':
				network_error_handler({
					event:event,
					success: navigate
				});
				break;
			case 'trigger_countryID_change_hint':
				network_error_handler({
					event:event,
					success: broadcastNetworkErrorHint,
				});
				break;
		}
	}
	if (event.data.consent_state) {
		if (event.data.consent_state.measurement) {
			sentry_enable();
		} else {
			sentry_disable();
		}
	}
}

function navigate(url, client) {
	client.postMessage({
		action: 'window.location.replace',
		url: url
	});
	// very bad browser compatibility
	//return client.navigate(url);
}

function network_error_handler(options) {

	options.event.waitUntil(self.clients.claim().then(() => {
			return self.clients.matchAll({type: 'window'});
		}).then(clients => {
			return clients.map(client => {
				return 	getVarFromDB('v', 'country_list_requested').then(ts => {
					ts = ts || 0;
					if(ts < (Date.now() - (1800000))) { //wait for a half hour
						putDB(Date.now(), 'country_list_requested');
						return try_get_to_country_domain().then(url => {
							return options.success(url, client);
						}).catch(() => {
							// TODO if user or we have network problems but country domain not changed
							// refresh to page
							return navigate(self.location.origin, client);
						});
					} else {
						return navigate(self.location.origin, client);
					}
				});
			});
		})
	);
}

function try_get_to_country_domain() {
	return new Promise((resolve, reject) => {
		const swScriptUrl = new URL(self.location);
		let port = swScriptUrl.port === '' ? swScriptUrl.port : ':' + swScriptUrl.port;
		let i = 0;
		
		function try_next_tdl() {
			let tdl = self.country_list_tdls[i];
			let start_url = 'https://www.locanto.' + tdl + port + '/';
			if (i < self.country_list_tdls.length) {
				fetch_country_domain(start_url).then(data => {
					resolve(data);
				}).catch(error => {
					if(error.message === 'no_change') {
						reject(error);
					} else {
						++i;
						try_next_tdl();
					}
				});
			} else {
				// all done
				reject();
			}
		}
		try_next_tdl();
	});
}

function fetch_country_domain(server) {
	return new Promise((resolve, reject) => {
		let url = server + 'api/ajax/general/?action=country_domain';
		let headers = new Headers({
			'Content-Type': 'application/json',
		});
		const countryListInit = {
			method: 'OPTIONS',
			headers: headers,
			cache: 'no-cache'
		};
		fetch(url, countryListInit)
			.then(response => response.json())
			.then(function(response) {
				// Get a URL object for the service worker script's location.
				const swScriptUrl = new URL(self.location);
				let originURL = swScriptUrl.origin + '/';
				getVarFromDB('v','countryID').then(countryID => {
					self.countryID = countryID;
					let countryIDBasedURL = response[self.countryID] ? response[self.countryID].base_url : null;

					if(originURL !== countryIDBasedURL) {
						resolve(countryIDBasedURL);
					}
					if(response.status!==200 && response.status !== undefined) {
						throw new Error(response.status);
					}
				});
				return false;
			})
			.catch(function(error) {
				///if status code 401...
				reject(error);
			});
	});
}

function broadcastNetworkErrorHint(url){
	// From service-worker.js:
	/*let channel = new BroadcastChannel('yalwa');
	channel.postMessage({action: 'showErrorHint',url: url});*/
	self.clients.matchAll().then(function (clients){
		clients.forEach(function(client){
			client.postMessage({
				action: 'showErrorHint',
				url: url
			});
		});
	});
}

function call_countryID(){
	self.clients.matchAll().then(function (clients){
		clients.forEach(function(client){
			client.postMessage({
				action: 'send_countryID'
			});
		});
	});
}

function createDB() {
	let open = indexedDB.open('yalwa', 1);

	open.onupgradeneeded = function() {
		let db = open.result;
		db.createObjectStore('v', { autoIncrement: true });
	};
	open.onsuccess = function(e) {
		e.target.result.close();
	};
}

function putDB(value, key) {

	let open = indexedDB.open('yalwa', 1);

	open.onupgradeneeded = function() {
		let db = open.result;
		db.createObjectStore('v', { autoIncrement: true });
	};

	open.onsuccess = function() {
		let db = open.result;
		if(db.objectStoreNames.contains('v')) {
			let tx = db.transaction('v', 'readwrite');
			tx.oncomplete = () => {db.close();};
			tx.objectStore('v').put(value, key);
		} else {
			db.close();
			createDB();
		}
	};
}

function getVarFromDB(objectStoreName, key) {
	return new Promise((response, reject) => {
		let open = indexedDB.open('yalwa', 1);
		open.onsuccess = function() {
			let db = open.result;
			if(db.objectStoreNames.contains(objectStoreName)) {
				let tx = db.transaction(objectStoreName, 'readonly');
				let store = tx.objectStore(objectStoreName);
				let store_request = store.get(key);
				tx.oncomplete = () => {
					db.close();
				};
				store_request.onsuccess = function(event) {
					response(event.target.result);
				};
				store_request.onerror = function() {
					reject(new Error('getVarFromDB store_request error'));
				};
			} else {
				db.close();
				createDB();
				reject(new Error('objectStoreNames do not contains objectStoreName: ' + objectStoreName + ' trying to create it'));
			}
		};
		open.onerror = function(event){
			reject(open.error || new Error('indexedDB open error'));
		};
	});
}

function sentry_init() {
	if (location.port) {
		return; // dont enable on DEV by default, too many false positives
	}
	const import_scripts_url = location.origin.replace('www', 'api') + '/js/77777_7777/shared/sentry.min.js';
	self.importScripts(import_scripts_url);
	Sentry.init({
		dsn: 'https://1d38b4c957de49a6af070af95bc317d4@sentry.io/1793688',
		environment: location.port ? 'dev' + parseInt(location.port.substr(-2)) : 'sw'
	});
	
	self.addEventListener('error', event => {
		if (typeof Sentry !== 'undefined') {
			Sentry.captureException(event);
		}
	});
}

function sentry_log(value) {
	if (typeof Sentry !== 'undefined') {
		if (typeof(value) === 'string') {
			Sentry.captureMessage(value);
		} else {
			Sentry.captureException(value);
		}
	}
}

function sentry_disable() {
	if (typeof Sentry !== 'undefined') {
		Sentry.getCurrentHub().getClient().getOptions().enabled = false;
	}
}

function sentry_enable() {
	if (typeof Sentry !== 'undefined') {
		Sentry.getCurrentHub().getClient().getOptions().enabled = true;
	}
}

function sentry_include() {
	return Math.floor(Math.random() * 10000) <= 25 || location.port; // Means: show in 0.25% of the time
}