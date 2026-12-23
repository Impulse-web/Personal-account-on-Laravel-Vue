<template>
    <div class="home-page">
        <h1>Добро пожаловать</h1>

        <router-link to="/login" class="button button-aqua">Войти в личный кабинет</router-link>
    </div>
</template>

<script>
export default{
    data(){
        return;
    },
}
</script>

<style scoped>
    .home-page{
        max-width: 500px;
        margin: 60px auto;
        text-align: center;
    }
</style>