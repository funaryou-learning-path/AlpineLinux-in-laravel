FROM ubuntu:latest

# 非対話モードでインストール
ENV DEBIAN_FRONTEND=noninteractive

# Homebrewに必要なパッケージをインストール
RUN apt-get update && apt-get install -y \
    curl \
    git \
    build-essential \
    procps \
    file \
    sudo \
    x11-apps \
    xterm \
    gedit \
    firefox \
    evince \
    epiphany-browser


# 一般ユーザーを作成（Homebrewはrootでの実行を推奨しない）
RUN useradd -m -s /bin/bash brew && \
    echo 'brew ALL=(ALL) NOPASSWD:ALL' >> /etc/sudoers

# ユーザーを切り替え
USER brew
WORKDIR /home/brew

# HomebrewをインストールするためのPATH設定
ENV PATH="/home/linuxbrew/.linuxbrew/bin:/home/linuxbrew/.linuxbrew/sbin:$PATH"

# 作業ディレクトリをマウント用に設定
WORKDIR /workdir

CMD ["/bin/bash"]