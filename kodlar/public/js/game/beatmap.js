class Beatmap {
	/**
	 * @type {string}
	 */
	name;
	/**
	 * @type {string}
	 */
	artist;
	/**
	 * @type {string}
	 */
	albumArt;

	/**
	 * @type {Number}
	 */
	maxLanes;
	/**
	 * @type {Number}
	 */
	bpm;
	/**
	 * @type {Note[]}
	 */
	notes;

	constructor(json) {
		if (json === "" || json == null) {
			this.name = "Track 01";
			this.artist = "Unknown Artist";
			this.albumArt = "";
			this.maxLanes = 4;
			this.bpm = 60;
			this.notes = [];
		} else {
			const parsed = JSON.parse(json);
			this.name = parsed.name;
			this.artist = parsed.artist;
			this.albumArt = parsed.albumArt;
			this.maxLanes = parsed.maxLanes;
			this.bpm = parsed.bpm;

			this.notes = parsed.notes.map(x => new Note(x));
		}
	}

	getNotesInRange(time, speed) {
		return this.notes.filter(x => {
			switch (x.type) {
				case "long":
					const startTime = (x.time) - (1000 / speed);
					const endTime = (x.time + x.length + 100) + (1500 / speed);
					return startTime < time && time < endTime;
				default:
					return (x.time - time) > (-100 / speed) && (x.time - time) < (1500 / speed) && x.state !== "hit";

			}
		});
	}

	/**
	 * @param time
	 * @param downLanes {boolean[]}
	 * @returns {MissedNotesResult}
	 */
	processMissedNotes(time, downLanes) {
		const missed = this.notes.filter(x => {
			return x.type === "normal" && (x.time - time) < (-100) && x.state !== "hit" && x.state !== "miss";
		});
		missed.forEach(x => x.state = "miss");
		const held = this.notes.filter(x => {
			return x.type === "long" && x.state === "held" && (x.time - time + x.length) > 0;
		});
		held.forEach(x => {
			if (!downLanes[x.lane]) x.state = "miss";
		});
		return new MissedNotesResult(missed, held.filter(x => x.state === "held"));
	}

	/**
	 * @returns {HitNoteResult}
	 */
	hitLane(laneIndex, time, speed) {
		speed = speed || 1;
		const notes = this.notes.filter(x => {
			return (x.time - time) > (-200) && (x.time - time) < (200 / speed) && (x.state === "ready" || x.state === "held") && x.lane === laneIndex
		});
		if (notes.length > 0) {
			const hitNote = notes[notes.length - 1];
			hitNote.state = hitNote.type === "long" ? "held" : "hit";
			return new HitNoteResult(hitNote, calculateScore(hitNote, time));
		}
	}
}

class Note {
	/**
	 * @type {Number}
	 */
	id = 0;
	/**
	 * @type {Number}
	 */
	lane = 0;
	/**
	 * @type {Number}
	 */
	time = 0;
	/**
	 * @type {"normal"|"long"|"trap"}
	 */
	type = "normal";
	/**
	 * @type {Number}
	 */
	length = 0;
	/**
	 * @type {"ready"|"hit"|"miss"|"held"}
	 */
	state = "ready";

	constructor(obj) {
		this.id = obj.id;
		this.lane = obj.lane;
		this.time = obj.time;
		this.type = obj.type;
		this.length = obj.length;
		this.state = "ready";
	}
}

class HitNoteResult {
	/**
	 * @type {Note}
	 */
	note;
	/**
	 * @type {Number}
	 */
	score;

	constructor(note, score) {
		this.note = note;
		this.score = score;
	}
}

class MissedNotesResult {
	/**
	 * @type {Note[]}
	 */
	missedNotes;
	/**
	 * @type {Note[]}
	 */
	heldNotes;

	constructor(missedNotes, heldNotes) {
		this.missedNotes = missedNotes;
		this.heldNotes = heldNotes;
	}
}
