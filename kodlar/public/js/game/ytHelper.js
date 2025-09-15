// Load the IFrame Player API code asynchronously.
const tag = document.createElement('script');
tag.src = "https://www.youtube.com/player_api";
const firstScriptTag = document.getElementsByTagName('script')[0];
firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

// Replace the 'ytplayer' element with an <iframe> and
// YouTube player after the API code downloads.
let ytPlayer = {
	getCurrentTime() {
		return 5;
	}
};
let ytTime = 0;
let ytTimeDiff = 0;

function onYtPlayerReady() {
	game.audioReady();
}

function onYouTubePlayerAPIReady() {
	ytPlayer = new YT.Player('ytplayer', {
		videoId: ytvid,
		playerVars: {
			'playsinline': 1,
			'autoplay': 0,
			'mute': 0,
			'cc_load_policy': 0,
			'controls': 0,
			'disableKb': 1,
			'fs': 0,
			'origin': location.protocol + "//" + location.host,
			'rel': 0,
			'widget_referrer': "webFestival"
		},
		events: {
			"onReady": onYtPlayerReady
		}
	});

	let lastYtUpdateTime = Date.now();
	const updateYtTime = () => {
		let now = Date.now();
		let delta = now - lastYtUpdateTime;

		let state = -1;

		try {
			state = ytPlayer.getPlayerState();
		} catch {

		}

		if (state === 1)
			ytTime += delta;

		lastYtUpdateTime = now;
		requestAnimationFrame(updateYtTime);
	};
	const checkYtTimeDiff = () => {
		try {
			let y = ytPlayer.getCurrentTime() * 1000;
			ytTimeDiff = ytTime - (y);

			if (Math.abs(ytTimeDiff) > 20) {
				ytTime = Math.round(y);
			}
		} catch {

		} finally {
			requestAnimationFrame(checkYtTimeDiff);
		}
	};
	updateYtTime();
	checkYtTimeDiff();
}
