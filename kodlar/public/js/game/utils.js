const delay = (time) => {
	return new Promise(resolve => setTimeout(resolve, time));
}

/**
 * @param note {Note}
 * @param time {Number}
 */
const calculateScore = (note, time) => {
	let dist = note.time - time;
	let score = (dist >= 0) ?
		20 - Math.round((dist) / 10) :
		11 - Math.round(Math.abs(dist) / 10);
	return Math.max(0, score);
}
