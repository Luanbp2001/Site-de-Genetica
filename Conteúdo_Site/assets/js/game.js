var canvas, 
    ctx, 
    img,
    acertos = 0,
    erros = 0,
    currentQuestion = 0,
    _order = [],
    bloco={
        _elementos:[],
        insere: function(x,y,altura, largura){
            this._elementos.push({
                x,
                y,
                altura,
                largura,
                cor: "green"
            });
        },
        desenha: function(){
            for(var i = 0, tam = this._elementos.length; i < tam; i++){
                    var obs = this._elementos[i];
                    ctx.fillStyle = obs.cor;
                    ctx.fillRect(obs.x, obs.y, obs.largura, obs.altura);
                }
        },
        limpa: function(){
            this._elementos = [];
        },
        remove: function(quant){
            this._elementos.splice(0,quant);
        }
    },
    retangulos={
        _elementos: [],
        insere:function(x,y,quantBlocos, altura = 20 , largura = 100){
            this._elementos.push({
                i: this._elementos.length + 1,
                x,
                y,
                quantBlocos,
                altura,
                largura,
                cor: "red"
            });
        },
        desenha: function(){
            for(var i = 0, tam = this._elementos.length; i < tam; i++){
                    var obs = this._elementos[i];
                    ctx.fillStyle = obs.cor;
                    ctx.fillRect(obs.x, obs.y, obs.largura, obs.altura);
                    ctx.fillStyle = "#fff";
                    ctx.font = "14px Arial";
                    ctx.fillText("Apomorfia "+ obs.i, obs.x + 35, obs.y + obs.altura - 10); 
                }
        },
        limpa: function(){
            this._elementos = [];
        },
        remover:function(i){
            bloco.remove(this._elementos[i].quantBlocos)
            this._elementos.splice(i,1);
        }
    };

function loadImage(){
    canvas = document.getElementById("meu-canvas");
    canvas.width = 900;
    canvas.height = 606;

    //seta contexto
    ctx = canvas.getContext("2d");

    img = new Image();
    img.src = _src;

    //insere os blocos
    positions.blocos.forEach( b => bloco.insere(b.x,b.y,b.altura,b.largura) );
    //retangulos
    //positions.retangulos.forEach( (r,i) => retangulos.insere(r.x,r.y,respostas[i].imgs.length, r.altura, r.largura) );
    positions.retangulos.forEach( (r,i) => retangulos.insere(r.x,r.y,r.blocos, r.altura, r.largura) );
        
    roda();
    
    
}

function roda(){
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.drawImage(img, 0,0);
    bloco.desenha();
    retangulos.desenha();
    window.requestAnimationFrame(roda);
}

const questionSelect= $("#optionSelect");

function loadOrder(){
    if(_order.length > 0)
        _order = [];
    
    for(var i=0, tam = respostas.length; i < tam; i++ ){
        _order.push(i);
    }
}

function loadCorrespondentImag(i){
    $("#imagens").html("");
    respostas[i].imgs.forEach((index)=>{
        $("#imagens").append(`<img src="${_url}/${index}.png" alt="Elemento da filogenia" class="img-fluid">`)
    });
}

function escoreControl(acerto)
{
    if(acerto)
        acertos += 1;
    else
        erros += 1;
    
    $("#acertos").text(acertos);
    $("#erros").text(erros);
}

function setAlert(c, txt){
    
    const _divAlert = $("#alert");

    _divAlert
        .removeClass("alert-danger")
        .removeClass("alert-warning")
        .removeClass("alert-success")
        .removeClass("alert-primary")
        .addClass(c)
        .html(txt);

    var blink = setInterval(()=>{
                _divAlert.css('visibility',_divAlert.css('visibility') == 'hidden' ? 'visible' : 'hidden');
            },150);

    setTimeout(()=>clearInterval(blink), 600);
    _divAlert.css('visibility','visible');
    
}

function reset(){
    currentQuestion = acertos =  erros = 0;
    
    $("#acertos").text(acertos);
    $("#erros").text(erros);
    $("#imagens").html("");
    
    setAlert('alert-primary','Escolha uma característica como apomorfia. ');
    
    retangulos.limpa();
    bloco.limpa();



    main();
}

function loadQuestions(){
    
    if(currentQuestion >= respostas.length){
        questionSelect.prop("disabled", true);
        setAlert('alert-warning', `<h5>Parabéns!</h5>
                                   <em>Que bom que conseguiu finalizar.<br>
                                   Se quiser tentar novamente clique <a href="#" onclick="reset();">aqui</a>
                                   </em> `);
        return;
    }

    questionSelect.prop("disabled", false);

    const 
        questionLabel = $("#optionLabel"),
        itemOption = (i,t)=> `<option value="${i}">${t}</option>`,
        load = ()=>{
            questionSelect.append(itemOption("","Selecione..."));
            _order.forEach((item)=>{
                questionSelect.append(itemOption(respostas[item].option,respostas[item].label))
            });
        };
        questionLabel.text("Apomorfia "+(currentQuestion+1));
        questionSelect.attr('key', respostas[currentQuestion].input);
        questionSelect.html("").val("");
        load();
        shuffle(_order);
}

function removerItem(e){
    
    const r = respostas.find(r => r.input == e.getAttribute('key'));

    if(e.value != r.option){
        setAlert("alert-danger","<strong>Esta característica não está compartilhada aqui</strong>, que tal dar uma olhada na matriz de caracteres?")
        e.classList.add('is-invalid');
        escoreControl(false);
    }
    else{
        setAlert("alert-success","Muito bem!")
        escoreControl(true);
        loadCorrespondentImag(currentQuestion);
        retangulos.remover(0);
        e.classList.remove('is-invalid');
        currentQuestion++;
        loadQuestions();
    }
}

function shuffle(array) {
    var currentIndex = array.length, temporaryValue, randomIndex;

    // While there remain elements to shuffle...
    while (currentIndex) {

        // Pick a remaining element...
        randomIndex = Math.floor(Math.random() * currentIndex--);
        // And swap it with the current element.
        temporaryValue = array[currentIndex];
        array[currentIndex] = array[randomIndex];
        array[randomIndex] = temporaryValue;
    }
}

function main(){
    loadImage();
    //load();
    loadOrder();
    shuffle(_order);
    loadQuestions();
}


function tableAlterValue(e){ e.text( e.text() != 0 ? 0 : 1) }

$(document).ready(()=>{
    
    questionSelect.change(function(){ removerItem(this) });

    $(".clicavel").click(function(){
        
        tableAlterValue($(this));
        
        if(!$(this).hasClass("bg-success"))
            $(this).addClass("bg-success")
        else
            $(this).removeClass("bg-success")

    
    });
    
    main();
})