const form = document.getElementById('triagemForm');

form.addEventListener('submit', e => {
    e.preventDefault();

    const data = {
        paciente: {
            nome: form.nome.value,
            contacto: form.contacto.value
        },
        triagem: {
            classificacao_risco: form.classificacao_risco.value,
            queixa_principal: form.queixa_principal.value
        },
        sinais: {
            temperatura: form.temperatura.value,
            pressao_arterial: form.pressao_arterial.value,
            frequencia_cardiaca: form.frequencia_cardiaca.value,
            saturacao_oxigenio: form.saturacao_oxigenio.value
        }
    };

    if (navigator.onLine) {
        enviarServidor(data);
    } else {
        guardarOffline(data);
        alert("Sem internet. Dados guardados localmente.");
    }
});

function guardarOffline(data) {
    const tx = db.transaction("triagens", "readwrite");
    tx.objectStore("triagens").add(data);
}

function enviarServidor(data) {
    fetch('/api/triagens', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
        },
        body: JSON.stringify(data)
    }).then(response => {
        if (!response.ok) {
            throw new Error('Erro na requisição: ' + response.status);
        }
        return response.json(); // transforma resposta em JSON
    })
    .then(json => {
        console.log("Resposta do servidor:", json);
        alert("Triagem registada com sucesso! ID: " + (json.paciente_id));
    })
    .catch(error => {
        console.error("Falha ao enviar:", error);
        alert("Erro ao enviar triagem. Dados serão guardados offline.");
        guardarOffline(data); // opcional: salva local se falhar
    });
}
window.addEventListener('online', () => {
    const tx = db.transaction("triagens", "readwrite");
    const store = tx.objectStore("triagens");

    store.openCursor().onsuccess = e => {
        const cursor = e.target.result;
        if (cursor) {
            enviarServidor(cursor.value);
            store.delete(cursor.key);
            cursor.continue();
        }
    };
});
