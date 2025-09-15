const noteColors = ["#00ff00", "#ff0000", "#ffff00", "#0000ff", "#ff5500"];
//const laneBackgroundColors = ["hsl(120,100%,90%)", "hsl(0,100%,90%)", "hsl(60,100%,90%)", "hsl(240,100%,90%)", "hsl(20,100%,90%)"];
const laneBackgroundColors = ["hsl(271,100%,30%)", "hsl(271,100%,30%)", "hsl(271,100%,30%)", "hsl(271,100%,30%)", "hsl(271,100%,30%)"];

class Game {
	/**
	 * @type {boolean}
	 */
	started = false;
	/**
	 * @type {Beatmap}
	 */
	beatmap;
	/**
	 * @type {HTMLElement}
	 */
	progress;
	/**
	 * @type {HTMLCanvasElement}
	 */
	canvas;
	/**
	 * @type {CanvasRenderingContext2D}
	 */
	ctx;

	/**
	 * @type {"audio"|"youtube"|"video"|null}
	 */
	timeSource;

	/**
	 * @type {Number}
	 */
	hitDistance = 50;

	/**
	 * @type {ComboCircle}
	 */
	comboCircle;

	/**
	 * @type {Number}
	 */
	speed;

	/**
	 * @type {Number}
	 */
	trackTime = 0;

	combo = 0;
	multiplier = 1;
	score = 0;
	_shownScore = 0;
	_startedUpload = false;

	/**
	 * @type {0|1|2|3}
	 * @private
	 */
	_debugLevel = 0;

	/**
	 * @type {Number}
	 * @private
	 */
	_lastTime = 0;

	/**
	 * @type {Number}
	 * @private
	 */
	_lastFrameTime = 0;

	/**
	 * @type {boolean}
	 * @private
	 */
	_editMode = false;

	/**
	 * @type {boolean[]}
	 */
	downLanes = [];

	/**
	 * @param canvas {HTMLCanvasElement}
	 * @param beatmap {Beatmap}
	 * @param timeSource  {"audio"|"youtube"|"video"|null}
	 */
	constructor(canvas, beatmap, timeSource) {
		this.beatmap = beatmap;
		this.canvas = canvas;
		this.ctx = this.canvas.getContext('2d');
		this.timeSource = timeSource;
		this.progress = document.getElementById("progress");

		this.comboCircle = new ComboCircle(".circular-progress", ".circular-progress-inner");
		this.comboCircle.update("1x", 0);

		this._editMode = false;

		this._lastTime = Date.now();

		for (let i = 0; i < this.beatmap.maxLanes; i++) {
			this.downLanes[i] = false;
		}

		let lastPlayerUpdateTime = Date.now();
		let player = document.getElementById("player");
		if (timeSource === "video") {
			const updatePlayerTime = () => {
				let now = Date.now();
				let delta = now - lastPlayerUpdateTime;

				let state = -1;

				try {
					state = player.paused;
				} catch {

				}

				if (state !== true)
					this.trackTime += delta;

				lastPlayerUpdateTime = now;
				requestAnimationFrame(updatePlayerTime);
			};
			const checkYtTimeDiff = () => {
				try {
					let y = player.getCurrentTime() * 1000;
					let playerTimeDiff = this.trackTime - (y);

					if (Math.abs(playerTimeDiff) > 20) {
						this.trackTime = Math.round(y);
					}
				} catch {

				} finally {
					requestAnimationFrame(checkYtTimeDiff);
				}
			};
			updatePlayerTime(Date.now());
			checkYtTimeDiff();
			this.audioReady();
		}

		this.speed = parseFloat(localStorage.getItem("game.speed")) || .4;
		if (this.beatmap.maxLanes > 4)
			document.getElementById("5k").style.display = "block"
		this._render();
	}

	/**
	 * @param hitNote {HitNoteResult}
	 * @param ignoreCombo {boolean=false}
	 */
	addScore(hitNote, ignoreCombo) {
		if (typeof ignoreCombo !== "boolean") ignoreCombo = false;
		if (hitNote == null) return;
		if (hitNote.score > 0 && !ignoreCombo)
			this.combo++;
		this.multiplier = Math.pow(2, Math.min(3, Math.floor(this.combo / 8)));
		this.score += hitNote.score * this.multiplier;
		this.comboCircle.update(this.multiplier + "x", this.multiplier === 8 ? 100 : (this.combo % 8) * 12.5)
	}

	hitLane(laneIndex) {
		if (this._editMode) return;
		const res = this.beatmap.hitLane(laneIndex, this.trackTime, this.speed);
		this.addScore(res);
	}

	_render() {
		let time = Date.now();
		let deltaTime = time - this._lastTime;

		if (this.trackTime >= 0)
			switch (this.timeSource) {
				case "youtube":
					this.trackTime = ytTime;
					try {
						this.duration = Math.floor(ytPlayer.getDuration()) * 1000;
					} catch (_) {
						this.duration = Number.MAX_SAFE_INTEGER;
					}
					break;
				case "video":
					//this.trackTime = document.getElementById("player").currentTime * 1000;
					break;
				default:
					if (!this._editMode)
						this.trackTime += deltaTime;
					break;
			}
		else if (this.started) {
			this.trackTime += deltaTime;
		}

		this.progress?.style.setProperty("--video-progress", (this.trackTime * 100 / (this.beatmap.notes.sort((a, b) => b.time - a.time)[0].time + 5000)) + "%");

		this._renderBackground(this.ctx, deltaTime);

		const missed = this.beatmap.processMissedNotes(this.trackTime, this.downLanes);
		if (missed.missedNotes.length > 0) {
			this.combo = 0;
			this.addScore(new HitNoteResult(null, 0));
		}
		try {
			this.processMissedVolume(missed.missedNotes.length > 0, deltaTime);
		} catch (e) {

		}
		missed.heldNotes.forEach(note => {
			this.addScore(new HitNoteResult(note, deltaTime / 2), true);
		});
		const notes = this.beatmap.getNotesInRange(this.trackTime, this.speed);
		notes.forEach(x => {
			this._renderNote(x.id, x);
		});


		if (this._debugLevel > 1) {
			this._outlinedText("Speed: " + this.speed, 5, 800 - 31);
			if (this.timeSource === "youtube")
				this._outlinedText(`Time(${this.timeSource}): ${this.trackTime} (${Math.round(ytTimeDiff)})`, 5, 800 - 18);
			else
				this._outlinedText(`Time(${this.timeSource}): ${this.trackTime}`, 5, 800 - 18);
		}

		if (this._debugLevel > 0) {
			this._outlinedText(`${Math.round(1000 / deltaTime)}FPS`, 5, 800 - 5);
		}

		if (this.score > this._shownScore)
			this._shownScore += Math.random() * Math.max(1, (this.score - this._shownScore) / 5)
		if (this._shownScore > this.score)
			this._shownScore = this.score;
		document.getElementById("score").innerText = Math.round(this._shownScore).toLocaleString();

		this._lastFrameTime = Date.now() - time;
		this._lastTime = time;
		if (!this._startedUpload && this.trackTime >= this.duration) {
			this._startedUpload = true;
			fetch("/api/leaderboard", {
				method: "PUT",
				body: JSON.stringify({
					score: this.score,
					token: lbToken,
				}),
				headers: {
					"Content-Type": "application/json",
					"X-CSRF-TOKEN": csrf
				}
			}).then(x => x.text()).then(x => {
				window.location = `/leaderboard/${songId}#entry-${x}`;
			});
		}
		requestAnimationFrame(() => {
			this._render();
		});
	}

	//region Çizim fonksiyonları
	_renderBackground() {
		this.ctx.lineWidth = 3;
		const width = this.canvas.width / this.beatmap.maxLanes;
		for (let i = 0; i < this.beatmap.maxLanes; i++) {
			this._renderLaneBackground(i, this.beatmap.maxLanes);
		}
		this.ctx.strokeStyle = "#ddd";
		this._line(0, this.canvas.height - this.hitDistance, this.canvas.width, this.canvas.height - this.hitDistance)
		this._line(0, this.canvas.height - this.hitDistance - 30, this.canvas.width, this.canvas.height - this.hitDistance - 30)
		this.ctx.strokeStyle = "#aaa";
		for (let i = 1; i <= this.beatmap.maxLanes - 1; i++) {
			this._line(width * (i), 0, width * (i), this.canvas.height)
		}
		this.ctx.lineWidth = 6;
		this._line(0, 0, 0, this.canvas.height)
		this._line(this.canvas.width, 0, this.canvas.width, this.canvas.height)
	}

	/**
	 * @param lane {number}
	 * @param laneCount {number}
	 */
	_renderLaneBackground(lane, laneCount) {
		this.ctx.fillStyle = laneBackgroundColors[lane];
		if (this.downLanes[lane])
			this.ctx.fillStyle = laneBackgroundColors[lane].replace("30%", "35%");
		const laneWidth = this.canvas.width / laneCount;
		this.ctx.fillRect(lane * laneWidth, 0, laneWidth, 800);
	}

	/**
	 * @param id {any}
	 * @param note {Note}
	 * @param lane {number}
	 * @param distance {number}
	 */
	_renderNote(id, note) {
		let distance = (note.time - this.trackTime) * this.speed;
		if (note.type === "normal" && (distance < -100 || distance > 800)) return;

		const notePadding = 20;
		const noteHeight = 30;
		const newDistance = this.canvas.height - distance - this.hitDistance - noteHeight / 2;
		const laneWidth = 600 / this.beatmap.maxLanes;
		const noteWidth = 600 / this.beatmap.maxLanes - notePadding;

		const alpha = (100 - Math.round(distance / -1)) / 100;

		if (distance < 0)
			this.ctx.globalAlpha = alpha < 0 ? 0 : alpha;

		this.ctx.strokeStyle = noteColors[note.lane];
		this.ctx.fillStyle = noteColors[note.lane];
		this.ctx.beginPath();
		this.ctx.roundRect(laneWidth * note.lane + notePadding / 2, newDistance, noteWidth, noteHeight, 16);
		this.ctx.stroke();
		this.ctx.fill();

		if (note.type === "long") {
			this.ctx.globalAlpha = note.state === "miss" ? 0.5 : note.state === "held" ? 1 : 0.5;
			const tailWidth = 30;
			const tailHeight = (note.length * this.speed);

			this.ctx.beginPath();
			this.ctx.roundRect((laneWidth * note.lane) + (laneWidth / 2) - (tailWidth / 2), newDistance - tailHeight, tailWidth, tailHeight + 10, 15);
			if (note.state !== "miss")
				this.ctx.fill();
			this.ctx.stroke();
			this.ctx.globalAlpha = 1;
		}

		if (this._debugLevel > 2) {
			this._outlinedText("id: " + id, (laneWidth * note.lane) + laneWidth / 2 - 15, newDistance + noteHeight / 2 - 2)
			this._outlinedText("score: " + calculateScore(note, this.trackTime), (laneWidth * note.lane) + laneWidth / 2 - 15, newDistance + noteHeight / 2 + 12)
		}
		if (distance < 0)
			this.ctx.globalAlpha = 1;
	}

	/**
	 * @param text {string}
	 * @param x {number}
	 * @param y {number}
	 * @param [color='white'] {string}
	 * @param [outlineColor='black'] {string}
	 */
	_outlinedText(text, x, y, color, outlineColor) {
		this.ctx.fillStyle = outlineColor || "black";
		this.ctx.fillText(text, x - 1, y + 1);
		this.ctx.fillText(text, x - 1, y - 1);
		this.ctx.fillText(text, x + 1, y + 1);
		this.ctx.fillText(text, x + 1, y - 1);
		this.ctx.fillStyle = color || "white";
		this.ctx.fillText(text, x, y);
	}

	/**
	 * @param fromX {number}
	 * @param fromY {number}
	 * @param toX {number}
	 * @param toY {number}
	 */
	_line(fromX, fromY, toX, toY) {
		this.ctx.beginPath();
		this.ctx.moveTo(fromX, fromY);
		this.ctx.lineTo(toX, toY);
		this.ctx.stroke();
		this.ctx.closePath();
	}

	//endregion

	// #region Event handlers
	/**
	 * @param e {KeyboardEvent}
	 */
	keyDownEventHandler(e) {
		let preventDefault = true;
		switch (e.key.toUpperCase()) {
			case "D": {
				if (this.downLanes[0]) break;
				this.hitLane(0);
				this.downLanes[0] = true;
				break;
			}
			case "F": {
				if (this.downLanes[1]) break;
				this.hitLane(1);
				this.downLanes[1] = true;
				break;
			}
			case "J": {
				if (this.downLanes[2]) break;
				this.hitLane(2);
				this.downLanes[2] = true;
				break;
			}
			case "K": {
				if (this.downLanes[3]) break;
				this.hitLane(3);
				this.downLanes[3] = true;
				break;
			}
			case "L": {
				if (this.downLanes[4]) break;
				this.hitLane(4);
				this.downLanes[4] = true;
				break;
			}
			case "M": {
				switch (this.timeSource) {
					case "youtube":
						try {
							if (ytPlayer.isMuted()) {
								ytPlayer.unMute()
							} else {
								ytPlayer.mute()
							}
						} catch {

						}
						break;
				}
				break;
			}
			case "E": {
				this._editMode = !this._editMode;
				if (this._editMode) {
					try {
						ytPlayer.pauseVideo();
					} catch {

					}
					this.canvas.classList.add("editing");
				} else {
					try {
						ytPlayer.playVideo();
					} catch {

					}
					this.canvas.classList.remove("editing");
				}
				break;
			}
			case "W":
				//canvas.classList.toggle("break");
				break;
			case "F3":
				this._debugLevel = (this._debugLevel + 1) % 4;
				break;
			case "ARROWUP": {
				if (!this._editMode) break;

				switch (this.timeSource) {
					case "youtube":
						ytPlayer.seekTo(ytPlayer.getCurrentTime() + .1);
						break;
					default:
						this.trackTime += 10;
						break;
				}
				break;
			}
			case "ARROWDOWN": {
				if (!this._editMode) break;

				switch (this.timeSource) {
					case "youtube":
						ytPlayer.seekTo(ytPlayer.getCurrentTime() - .1);
						break;
					default:
						this.trackTime -= 10;
						break;
				}
				break;
			}
			case "ARROWLEFT": {
				if (!this._editMode) break;

				switch (this.timeSource) {
					case "youtube":
						ytPlayer.seekTo(ytPlayer.getCurrentTime() - 1);
						break;
					default:
						this.trackTime -= 1000;
						break;
				}
				break;
			}
			case "ARROWRIGHT": {
				if (!this._editMode) break;

				switch (this.timeSource) {
					case "youtube":
						ytPlayer.seekTo(ytPlayer.getCurrentTime() + 1);
						break;
					default:
						this.trackTime += 1000;
						break;
				}
				break;
			}
			case " ":
				if (!this.isAudioReady) break;
				if (this.started) break;
				this.started = true;
				switch (this.timeSource) {
					case "video":
						document.getElementById("player").play();
						break;
					case "youtube":
						startYtVideo();
						break;
				}
				document.querySelector(".start_screen").remove();
				break;
			default:
				preventDefault = false;
				break;
		}
		if (preventDefault) {
			e.preventDefault();
		}
	}

	/**
	 * @param e {KeyboardEvent}
	 */
	keyUpEventHandler(e) {
		let preventDefault = true;
		switch (e.key.toUpperCase()) {
			case "D": {
				this.downLanes[0] = false;
				break;
			}
			case "F": {
				this.downLanes[1] = false;
				break;
			}
			case "J": {
				this.downLanes[2] = false;
				break;
			}
			case "K": {
				this.downLanes[3] = false;
				break;
			}
			case "L": {
				this.downLanes[4] = false;
				break;
			}
			default:
				preventDefault = false;
				break;
		}
		if (preventDefault) {
			e.preventDefault();
		}
	}

	// #endregion
	processMissedVolume(missed, delta) {
		const increaseAmount = delta / 10;
		switch (this.timeSource) {
			case "video":
				if (missed) {
					const player = document.getElementById("player");
					player.volume = player.volume * .6;
				} else {
					player.volume += increaseAmount / 100;
				}
				break;
			case "youtube":
				if (missed)
					ytPlayer.setVolume(ytPlayer.getVolume() * .6);
				else
					ytPlayer.setVolume(ytPlayer.getVolume() + increaseAmount);
				break;
		}
	}

	audioReady() {
		this.isAudioReady = true;
		document.querySelector(".start_screen p").innerText = "Başlamak için SPACE tuşuna basın";
	}
}

class ComboCircle {
	/**
	 * @type {HTMLElement}
	 */
	progressBar;
	/**
	 * @type {HTMLElement}
	 */
	progressBarInner;

	constructor(progressBar, progressBarInner) {
		this.progressBar = document.querySelector(progressBar);
		this.progressBarInner = document.querySelector(progressBarInner);
	}

	update(text, value) {
		this.progressBar.style.setProperty("--progress", (value * 3.6) + "deg")
		this.progressBarInner.innerText = text;
	}
}

const startYtVideo = () => {
	ytPlayer.playVideo();
	ytPlayer.unMute();
	setTimeout(() => {
	}, 1000);
}
