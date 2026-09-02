document.addEventListener('DOMContentLoaded', function () {
    const headContent = document.getElementById('head-content');
    const textContent = document.getElementById('text-content');
    const backButton = document.getElementById('back-button');

    if (!headContent || !textContent || !backButton) {
        return;
    }

    const originalHeadHtml = headContent.innerHTML;
    const originalTextHtml = textContent.innerHTML;

    backButton.addEventListener('click', function (event) {
        event.preventDefault();

        headContent.innerHTML = `
            <h2>申し訳ありません。</h2>
            <p>20歳未満の方は、このサイトは閲覧できません。</p>
        `;

        textContent.innerHTML = `
            <div class="button">
                <button type="button" id="return-button">戻る</button>
            </div>
        `;

        const returnButton = document.getElementById('return-button');
        if (returnButton) {
            returnButton.addEventListener('click', function () {
                headContent.innerHTML = originalHeadHtml;
                textContent.innerHTML = originalTextHtml;
            });
        }
    });
});
