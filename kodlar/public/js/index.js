const leaderboardList = document.getElementById("lbList");

const makeLeaderboardEntry = (rank, name, starCount, score) => {
	const container = document.createElement("DIV");
	container.setAttribute("class", "leaderboard-entry");

	const element1 = document.createElement("SPAN");
	element1.setAttribute("class", "rank");
	element1.innerHTML = rank;
	container.appendChild(element1);

	const element2 = document.createElement("SPAN");
	element2.setAttribute("class", "name");
	element2.innerHTML = name;
	container.appendChild(element2);

	const element3 = document.createElement("SPAN");
	element3.setAttribute("class", "score");
	element3.innerHTML = `${"⭐".repeat(starCount)} ${score}`;
	container.appendChild(element3);

	return container;
};

const addLeaderboardEntry = (rank, name, starCount, score) => {
	leaderboardList.appendChild(makeLeaderboardEntry(rank, name, starCount, score));
}

const clearLeaderboard = () => {
	while (leaderboardList.lastElementChild) {
		leaderboardList.lastElementChild.remove();
	}
}

const loadSongInfo = async (id) => {
	document.getElementById("pleaseSelect")?.remove();
	document.getElementById("songTitle").parentElement.parentElement.style.display = "flex";
	const leaderBoard = await fetch(`/api/leaderboard/${id}`).then(res => res.json());
	const songInfo = await fetch(`/api/songinfo/${id}`).then(res => res.json());

	clearLeaderboard();
	leaderBoard.forEach(entry => {
		addLeaderboardEntry(entry.rank, entry.username, entry.starCount ?? 0, entry.score);
	});

	document.getElementById("levelReq").innerText = songInfo.levelRequirement;
	document.getElementById("btnLevelReq").innerText = songInfo.levelRequirement;
	document.getElementById("songTitle").innerText = songInfo.title;
	document.getElementById("songArtist").innerText = songInfo.artist;
	document.getElementById("songArt").src = songInfo.album;

	if (songInfo.playable) {
		document.getElementById("playButton").removeAttribute("disabled");
		document.getElementById("playButton").onclick = () => {
			window.location = `/play/${id}`;
		}
	} else {
		document.getElementById("playButton").setAttribute("disabled", "disabled");
	}
}
