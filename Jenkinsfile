pipeline {
    agent any
    
    stages {
        stage('Source') {
            steps {
                echo "Source stage is running"
                sh 'echo "Fetching source code from repository..."'
                sh 'ls -la'
            }
        }
        
        stage('Build') {
            steps {
                echo "Build stage is running"
                sh 'echo "Building Docker images..."'
                sh 'docker --version'
            }
        }
        
        stage('Test') {
            steps {
                echo "Test stage is running"
                sh 'echo "Running application tests..."'
                sh 'php --version'
            }
        }
        
        stage('Deploy') {
            steps {
                echo "Deploy stage is running"
                sh 'echo "Deploying application to server..."'
                sh 'docker-compose --version'
            }
        }
    }
    
    post {
        success {
            echo 'Pipeline completed successfully!'
        }
        failure {
            echo 'Pipeline failed!'
        }
    }
}