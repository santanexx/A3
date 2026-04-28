import hashlib
from pathlib import Path

from fastapi import FastAPI, Request, Form
from fastapi.responses import RedirectResponse, HTMLResponse
from fastapi.templating import Jinja2Templates
from starlette.middleware.sessions import SessionMiddleware

from database import query, query_one, execute

app = FastAPI()
app.add_middleware(SessionMiddleware, secret_key="chave-secreta-todolist-a3")

BASE_DIR = Path(__file__).resolve().parent
templates = Jinja2Templates(directory=str(BASE_DIR / "templates"))


# ─── Helpers ────────────────────────────────────────────────────────────────────

def logged_in(request: Request) -> bool:
    return "usuario_id" in request.session


def redirect(url: str) -> RedirectResponse:
    return RedirectResponse(url=url, status_code=303)


# ─── Login ──────────────────────────────────────────────────────────────────────

@app.get("/login", response_class=HTMLResponse)
async def login_page(request: Request):
    if logged_in(request):
        return redirect("/")
    return templates.TemplateResponse("login.html", {"request": request, "erro": ""})


@app.post("/login", response_class=HTMLResponse)
async def login_post(request: Request, usuario: str = Form(...), senha: str = Form(...)):
    senha_md5 = hashlib.md5(senha.encode()).hexdigest()
    user = query_one(
        "SELECT * FROM usuarios WHERE usuario = %s AND senha = %s",
        (usuario, senha_md5),
    )
    if user:
        request.session["usuario_id"] = user["id"]
        request.session["usuario"] = user["usuario"]
        return redirect("/")
    return templates.TemplateResponse(
        "login.html",
        {"request": request, "erro": "Usuário ou senha inválidos."},
    )


# ─── Logout ─────────────────────────────────────────────────────────────────────

@app.get("/logout")
async def logout(request: Request):
    request.session.clear()
    return redirect("/login")


# ─── Index (listagem) ──────────────────────────────────────────────────────────

@app.get("/", response_class=HTMLResponse)
async def index(request: Request):
    if not logged_in(request):
        return redirect("/login")
    tarefas = query(
        "SELECT * FROM tarefas WHERE usuario_id = %s ORDER BY criado_em DESC",
        (request.session["usuario_id"],),
    )
    return templates.TemplateResponse(
        "index.html",
        {"request": request, "tarefas": tarefas, "session": request.session},
    )


# ─── Nova tarefa ────────────────────────────────────────────────────────────────

@app.get("/nova", response_class=HTMLResponse)
async def nova_page(request: Request):
    if not logged_in(request):
        return redirect("/login")
    return templates.TemplateResponse(
        "nova.html", {"request": request, "session": request.session}
    )


@app.post("/nova")
async def nova_post(
    request: Request, titulo: str = Form(...), descricao: str = Form("")
):
    if not logged_in(request):
        return redirect("/login")
    execute(
        "INSERT INTO tarefas (titulo, descricao, usuario_id) VALUES (%s, %s, %s)",
        (titulo.strip(), descricao.strip(), request.session["usuario_id"]),
    )
    return redirect("/")


# ─── Editar tarefa ──────────────────────────────────────────────────────────────

@app.get("/editar/{tarefa_id}", response_class=HTMLResponse)
async def editar_page(request: Request, tarefa_id: int):
    if not logged_in(request):
        return redirect("/login")
    tarefa = query_one(
        "SELECT * FROM tarefas WHERE id = %s AND usuario_id = %s",
        (tarefa_id, request.session["usuario_id"]),
    )
    if not tarefa:
        return redirect("/")
    return templates.TemplateResponse(
        "editar.html",
        {"request": request, "tarefa": tarefa, "session": request.session},
    )


@app.post("/editar/{tarefa_id}")
async def editar_post(
    request: Request,
    tarefa_id: int,
    titulo: str = Form(...),
    descricao: str = Form(""),
    status: str = Form(...),
):
    if not logged_in(request):
        return redirect("/login")
    execute(
        "UPDATE tarefas SET titulo=%s, descricao=%s, status=%s WHERE id=%s AND usuario_id=%s",
        (titulo.strip(), descricao.strip(), status, tarefa_id, request.session["usuario_id"]),
    )
    return redirect("/")


# ─── Concluir tarefa ────────────────────────────────────────────────────────────

@app.get("/concluir/{tarefa_id}")
async def concluir(request: Request, tarefa_id: int):
    if not logged_in(request):
        return redirect("/login")
    execute(
        "UPDATE tarefas SET status='concluida' WHERE id=%s AND usuario_id=%s",
        (tarefa_id, request.session["usuario_id"]),
    )
    return redirect("/")


# ─── Excluir tarefa ─────────────────────────────────────────────────────────────

@app.get("/excluir/{tarefa_id}")
async def excluir(request: Request, tarefa_id: int):
    if not logged_in(request):
        return redirect("/login")
    execute(
        "DELETE FROM tarefas WHERE id=%s AND usuario_id=%s",
        (tarefa_id, request.session["usuario_id"]),
    )
    return redirect("/")


# ─── Entrypoint ─────────────────────────────────────────────────────────────────

if __name__ == "__main__":
    import uvicorn

    uvicorn.run("main:app", host="127.0.0.1", port=8000, reload=True)
