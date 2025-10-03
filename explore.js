fetch('../data/songs.json')
  .then(response => response.json())
  .then(songs => {
    const grid = document.getElementById("explore-grid");

    songs.forEach(song => {
      const card = document.createElement("div");
      card.classList.add("song-card");

      card.innerHTML = `
        <img src="${song.cover}" alt="Album Art">
        <h3>${song.title}</h3>
        <p>by ${song.artist}</p>
        <audio controls>
          <source src="${song.file}" type="audio/mpeg">
          Your browser does not support the audio element.
        </audio>
        <a href="${song.file}" download class="btn">Download</a>
      `;

      grid.appendChild(card);
    });
  })
  .catch(error => console.error("Error loading songs:", error));