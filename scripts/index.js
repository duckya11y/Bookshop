    function doe() {
        let form = document.getElementById("formulier");
        let formdata = new FormData(form);


        fetch("data.php", {
            method: 'POST',
            body: formdata,
            
        })
        .then(response => response.text())
        .then(htmlContent => {
            document.getElementById("resultaat").innerHTML = htmlContent;
        })
        .catch(error => {console.log(error)
            
        });

    }

        function doe2() {
        let form = document.getElementById("formulier");
        let formdata = new FormData(form);


        fetch("data2.php", {
            method: 'POST',
            body: formdata,
            
        })
        .then(response => response.text())
        .then(htmlContent => {
            document.getElementById("author_result").innerHTML = htmlContent;
        })
        .catch(error => {console.log(error)
            
        });

    }


    function checkboxFilter() {
        let form = document.getElementById("formulier");
        let formdata = new FormData(form);


    }


    function test() {
        console.log("hoi");
    }