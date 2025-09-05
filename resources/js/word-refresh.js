import axios from "axios";

const word_box = document.getElementById("word_box");
function refresh_word() {
    axios
        .get("/api/random_word")
        .then((response) => {
            let word = response.data.word;
            console.log(word);
            word_box.innerText = word;
        })
        .catch((error) => {
            console.log(error);
        });
}

refresh_word();

word_box.addEventListener("click", (e) => {
    refresh_word();
})
