if (typeof psm_data === 'undefined') {
	psm_data = {
		debug: false,
		use_native_player_safari: false,
	};
} else {
	psm_data.debug                    = psm_data.debug === '1';
	psm_data.use_native_player_safari = psm_data.use_native_player_safari === '1';
}

window.addEventListener(
	'DOMContentLoaded',
	function () {
		const players = Plyr.setup(
			document.querySelectorAll( '.drppsm-player,.drppsm-video-player' ),
			{
				debug: psm_data.debug,
				iconUrl: drppsmPlyrAssets.iconUrl,
				blankVideo: drppsmPlyrAssets.blankVideo,
				urls: {
					youtube: {
						api: 'https://www.youtube.com/oembed?url=https%3A%2F%2Fwww.youtube.com%2Fwatch%3Fv%3D{0}&format=json',
					},
				},
				enabled: psm_data.use_native_player_safari ? ( ! /Safari/.test( navigator.userAgent ) || (/Safari/.test( navigator.userAgent ) && /Chrome|OPR/.test( navigator.userAgent ))) : true,
			}
		);

		for (let p in players) {
			if (players.hasOwnProperty( p )) {
				players[p].on(
					'loadedmetadata ready',
					function (event) {
						let instance = event.detail.plyr;

						if (instance.elements.original.dataset.plyr_seek !== undefined) {
							instance.currentTime = parseInt( instance.elements.original.dataset.plyr_seek );
						}
					}
				);
			}
		}
	}
);
